<?php

namespace App\Services;

/**
 * House builder: the price of a house the buyer designs on a plot, from the project's build settings
 * (Edit Project › House builder) and the buyer's choices (purchase page). The one place the price is worked out:
 * the page asks for it (PropertyController::houseQuote) and checkout charges it (ProjectPlotModel::applyHousePricing).
 *
 * Floors: the ground floor plus N upper floors ("3 floors" = ground + 3 upper). Every floor covers the plot:
 * plot sq. yd × sq. ft per sq. yd (9 → a 100 sq. yd plot gives 900 sq. ft a floor).
 * Construction items (balcony, mumty and whatever else the admin adds) either add area to the floors they apply to or
 * carry their own charge. Rooms with fittings (e.g. Washroom): a number per floor, each room with the goods the buyer
 * picks. Construction total = built-up sq. ft × build rate + item charges + options + extras + rooms; each GST the
 * admin added applies to that total. Plot cost = sq. yd × the plot rate.
 */
class HouseBuilderService
{
    /** The GST types an admin can add to a project, each with its own rate. */
    public const TAX_TYPES = ['igst' => 'IGST', 'cgst' => 'CGST', 'sgst' => 'SGST', 'ugst' => 'UGST'];

    /** How a construction item is charged (the unit shown beside its value). */
    public const CHARGES = [
        'area'      => ['label' => 'Adds area, priced at the build rate', 'unit' => 'sq. ft'],
        'per_sqft'  => ['label' => 'Rate on each sq. ft of the floor',    'unit' => '₹ / sq. ft'],
        'per_floor' => ['label' => 'Fixed amount on each floor',          'unit' => '₹ / floor'],
        'fixed'     => ['label' => 'Fixed amount, once for the house',    'unit' => '₹'],
    ];

    public const ITEM_FLOORS = ['all' => 'Every floor', 'ground' => 'Ground floor only', 'upper' => 'Each upper floor', 'top' => 'Top floor only'];

    public const CATEGORIES = ['Structure', 'Finishing', 'Electrical & plumbing', 'Site work', 'Approvals & fees', 'Other'];

    /** The Add room dropdowns: room → brand → goods. Starter lists; the admin can pick "Other" and type anything else. */
    public const ROOM_CATALOGUE = [
        'Washroom' => [
            'Jaquar'            => ['Basin tap', 'Shower set', 'Health faucet', 'Wall-hung WC', 'Wash basin', 'Geyser'],
            'Hindware'          => ['Wall-hung WC', 'Floor-mounted WC', 'Wash basin', 'Basin tap', 'Shower set'],
            'Cera'              => ['Wall-hung WC', 'Floor-mounted WC', 'Wash basin', 'Basin tap', 'Shower set'],
            'Parryware'         => ['Wall-hung WC', 'Floor-mounted WC', 'Wash basin', 'Basin tap', 'Shower set'],
            'Kohler'            => ['Wall-hung WC', 'Wash basin', 'Basin tap', 'Shower set', 'Bathtub'],
            'Grohe'             => ['Basin tap', 'Shower set', 'Health faucet', 'Concealed cistern'],
            'Roca'              => ['Wall-hung WC', 'Floor-mounted WC', 'Wash basin', 'Bathtub'],
        ],
        'Kitchen' => [
            'Hafele'            => ['Sink', 'Hob', 'Chimney', 'Soft-close hinges', 'Pull-out basket'],
            'Hettich'           => ['Soft-close hinges', 'Drawer system', 'Pull-out basket'],
            'Franke'            => ['Sink', 'Kitchen tap', 'Hob', 'Chimney'],
            'Carysil'           => ['Sink', 'Kitchen tap'],
            'Faber'             => ['Chimney', 'Hob', 'Built-in oven'],
            'Elica'             => ['Chimney', 'Hob'],
            'Kajaria'           => ['Floor tiles', 'Wall tiles'],
        ],
        'Bedroom' => [
            'Godrej Interio'    => ['Wardrobe', 'Bed', 'Side table', 'Dressing table'],
            'Hettich'           => ['Wardrobe fittings', 'Soft-close hinges'],
            'Greenply'          => ['Plywood', 'Laminate'],
            'Century Ply'       => ['Plywood', 'Laminate'],
            'Havells'           => ['Ceiling fan', 'Light fittings', 'Switches'],
            'Asian Paints'      => ['Interior paint', 'Wall texture'],
        ],
        'Living room' => [
            'Kajaria'           => ['Floor tiles', 'Wall tiles'],
            'Somany'            => ['Floor tiles', 'Wall tiles'],
            'Havells'           => ['Ceiling fan', 'Light fittings', 'Switches'],
            'Legrand'           => ['Switches', 'Sockets'],
            'Asian Paints'      => ['Interior paint', 'Wall texture'],
            'Berger'            => ['Interior paint', 'Wall texture'],
        ],
        'Dining room' => [
            'Godrej Interio'    => ['Dining table', 'Crockery unit'],
            'Kajaria'           => ['Floor tiles', 'Wall tiles'],
            'Havells'           => ['Ceiling fan', 'Light fittings', 'Switches'],
            'Asian Paints'      => ['Interior paint', 'Wall texture'],
        ],
        'Balcony' => [
            'Kajaria'           => ['Floor tiles', 'Wall tiles'],
            'Somany'            => ['Floor tiles', 'Wall tiles'],
            'Jaquar'            => ['Water tap'],
            'Havells'           => ['Light fittings'],
        ],
        'Pooja room' => [
            'Kajaria'           => ['Floor tiles', 'Wall tiles'],
            'Havells'           => ['Light fittings', 'Switches'],
            'Greenply'          => ['Plywood', 'Laminate'],
        ],
        'Staircase' => [
            'Kajaria'           => ['Floor tiles'],
            'Somany'            => ['Floor tiles'],
            'Havells'           => ['Light fittings', 'Switches'],
        ],
    ];

    private const FLOOR_NAMES = ['Ground', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth'];

    /** A project's build settings (defaults where none are saved). */
    public static function settings(?array $project): array
    {
        $raw = json_decode((string) ($project['house_builder'] ?? ''), true);

        return self::clean(is_array($raw) ? $raw : []);
    }

    /** Whether the project sells houses the buyer designs. */
    public static function enabled(?array $project): bool
    {
        $s = self::settings($project);

        return $s['enabled'] && $s['build_rate'] > 0;
    }

    /**
     * Settings as saved: numbers kept in range, blank names dropped, everything given a stable id (the buyer's choice is
     * stored by id, so renaming keeps past choices readable). Settings saved before items / GST rows are carried over.
     */
    public static function clean(array $in): array
    {
        $num = static fn ($v, float $min = 0, float $max = 1e12): float => min($max, max($min, round((float) $v, 2)));
        $id  = static fn ($v, string $p): string => preg_match('/^[a-z0-9_-]{1,40}$/i', (string) $v) ? (string) $v : $p . bin2hex(random_bytes(4));
        $txt = static fn ($v, int $len): string => mb_substr(trim(strip_tags((string) $v)), 0, $len);

        $floorScope = static fn ($floors) => is_array($floors) ? array_values(array_unique(array_map('intval', array_filter($floors, static fn ($f) => is_numeric($f) && $f >= 0 && $f <= 10)))) : null;
        $items = $in['items'] ?? [
            ['id' => 'ibalcony', 'name' => 'Balcony', 'category' => 'Structure', 'charge' => 'area', 'value' => $in['balcony_sqft'] ?? 80, 'floors' => 'upper', 'note' => 'e.g. 20 × 4 = 80'],
            ['id' => 'imumty', 'name' => 'Mumty', 'category' => 'Structure', 'charge' => 'area', 'value' => $in['mumty_sqft'] ?? 0, 'floors' => 'top', 'note' => ''],
        ];

        $out = [
            'enabled'          => ! empty($in['enabled']),
            'sqft_per_sqyd'    => $num($in['sqft_per_sqyd'] ?? 9, 0, 100) ?: 9.0,
            'build_rate'       => $num($in['build_rate'] ?? 0),
            'max_upper_floors' => (int) $num($in['max_upper_floors'] ?? 3, 0, 10),
            'taxes'            => [],   // [{type, rate}] — one row per GST type
            'items'            => [],
            'groups'           => [],   // [{id, name, options: [{id, label, price}]}] — the buyer picks one option per group
            'extras'           => [],   // [{id, name, price, max_qty}] — the buyer picks how many
            'rooms'            => [],   // [{id, name, included, max, extra_price, brands: [{id, name, goods: [{id, name, price, remarks}]}]}]
        ];
        foreach (self::taxRows($in) as $t) {
            $type = (string) ($t['type'] ?? '');
            if (isset(self::TAX_TYPES[$type]) && ! in_array($type, array_column($out['taxes'], 'type'), true)) {
                $out['taxes'][] = ['type' => $type, 'rate' => $num($t['rate'] ?? 0, 0, 100)];
            }
        }
        foreach ((array) $items as $i) {
            $name = $txt($i['name'] ?? '', 80);
            if ($name !== '') {
                $out['items'][] = ['id' => $id($i['id'] ?? '', 'i'), 'name' => $name,
                                   'category' => in_array($i['category'] ?? '', self::CATEGORIES, true) ? $i['category'] : 'Other',
                                   'charge' => isset(self::CHARGES[$i['charge'] ?? '']) ? $i['charge'] : 'area', 'value' => $num($i['value'] ?? 0),
                                   'floors' => isset(self::ITEM_FLOORS[$i['floors'] ?? '']) ? $i['floors'] : 'all',
                                   'note' => $txt($i['note'] ?? '', 200)];
            }
        }
        foreach ((array) ($in['groups'] ?? []) as $g) {
            $name = $txt($g['name'] ?? '', 80);
            if ($name === '') {
                continue;
            }
            $opts = [];
            foreach ((array) ($g['options'] ?? []) as $o) {
                $label = $txt($o['label'] ?? '', 100);
                if ($label !== '') {
                    $opts[] = ['id' => $id($o['id'] ?? '', 'o'), 'label' => $label, 'price' => $num($o['price'] ?? 0)];
                }
            }
            $out['groups'][] = ['id' => $id($g['id'] ?? '', 'g'), 'name' => $name, 'floors' => $floorScope($g['floors'] ?? null), 'options' => $opts];
        }
        foreach ((array) ($in['rooms'] ?? []) as $r) {
            $name = $txt($r['name'] ?? '', 80);
            if ($name === '') {
                continue;
            }
            // Goods saved before brands existed sit under one "Other" brand, keeping their ids.
            $rawBrands = $r['brands'] ?? (empty($r['goods']) ? [] : [['id' => 'bother', 'name' => 'Other', 'goods' => $r['goods']]]);
            $brands    = [];
            foreach ((array) $rawBrands as $b) {
                $bn = $txt($b['name'] ?? '', 80);
                if ($bn === '') {
                    continue;
                }
                $goods = [];
                foreach ((array) ($b['goods'] ?? []) as $g) {
                    $gn = $txt($g['name'] ?? '', 120);
                    if ($gn !== '') {
                        $goods[] = ['id' => $id($g['id'] ?? '', 'f'), 'name' => $gn, 'price' => $num($g['price'] ?? 0), 'remarks' => $txt($g['remarks'] ?? '', 200)];
                    }
                }
                $brands[] = ['id' => $id($b['id'] ?? '', 'b'), 'name' => $bn, 'goods' => $goods];
            }
            $included = (int) $num($r['included'] ?? 1, 0, 20);
            $out['rooms'][] = ['id' => $id($r['id'] ?? '', 'r'), 'name' => $name, 'floors' => $floorScope($r['floors'] ?? null), 'included' => $included,
                               'max' => max($included, (int) $num($r['max'] ?? 3, 0, 20)), 'extra_price' => $num($r['extra_price'] ?? 0), 'brands' => $brands];
        }

        return $out;
    }

    public static function availableOnFloor(array $item, int $floor, array $rooms = [], array $additions = []): bool
    {
        if (in_array(mb_strtolower(trim($item['name'])), $additions, true)) return true;
        if (is_array($item['floors'] ?? null) && !in_array($floor, $item['floors'], true)) {
            return false;
        }
        foreach ($rooms as $room) {
            if (strcasecmp(trim($room['name']), trim($item['name'])) === 0
                && !self::availableOnFloor($room, $floor, [], $additions)) {
                return false;
            }
        }
        return true;
    }

    /** The saved GST rows; the earlier shapes (a box per tax, or one type with a split rate) become rows. New settings start with IGST. */
    private static function taxRows(array $in): array
    {
        $saved = $in['taxes'] ?? null;
        if (is_array($saved) && array_is_list($saved)) {
            return $saved;
        }
        $rows = [];
        if (is_array($saved)) {
            foreach ($saved as $type => $rate) {
                if ((float) $rate > 0) {
                    $rows[] = ['type' => $type, 'rate' => $rate];
                }
            }
        } elseif (isset($in['tax_type'])) {
            $types = array_values(array_filter(explode('_', (string) $in['tax_type'])));
            foreach ($types as $type) {
                $rows[] = ['type' => $type, 'rate' => (float) ($in['tax_rate'] ?? 0) / count($types)];
            }
        }

        return $rows ?: [['type' => 'igst', 'rate' => 0]];
    }

    /**
     * The buyer's choices from the page (JSON or array):
     * {floors, options: {groupId: optionId}, extras: {extraId: qty}, rooms: {roomId: {floor: [[goodsId, …], …]}}, floor_plan}.
     */
    public static function selection($raw): array
    {
        $s = is_array($raw) ? $raw : json_decode((string) $raw, true);
        $s = is_array($s) ? $s : [];

        $rooms = [];
        foreach ((array) ($s['rooms'] ?? []) as $rid => $floors) {
            foreach ((array) $floors as $f => $list) {
                $rooms[(string) $rid][(int) $f] = [];   // an empty floor means the buyer wants none there
                foreach (array_values((array) $list) as $goods) {
                    $rooms[(string) $rid][(int) $f][] = array_values(array_map('strval', array_filter((array) $goods, 'is_scalar')));
                }
            }
        }

        $floorOptions = [];
        foreach ((array) ($s['floor_options'] ?? []) as $floor => $choices) {
            if (is_numeric($floor) && (int) $floor >= 0 && (int) $floor <= 10 && is_array($choices)) {
                $floorOptions[(int) $floor] = array_map('strval', array_filter($choices, 'is_scalar'));
            }
        }

        $floorAdditions = [];
        foreach ((array) ($s['floor_additions'] ?? []) as $floor => $names) {
            if (is_numeric($floor) && $floor >= 0 && $floor <= 10 && is_array($names)) {
                $floorAdditions[(int) $floor] = array_values(array_unique(array_map(
                    static fn ($name) => mb_strtolower(trim(mb_substr((string) $name, 0, 80))), array_filter($names, 'is_scalar'))));
            }
        }

        return [
            'floors'     => max(0, (int) ($s['floors'] ?? 0)),
            'floor_options' => $floorOptions,
            'floor_additions' => $floorAdditions,
            'options'    => array_map('strval', array_filter((array) ($s['options'] ?? []), 'is_scalar')),
            'extras'     => array_map('intval', array_filter((array) ($s['extras'] ?? []), 'is_numeric')),
            'rooms'      => $rooms,
            'floor_plan' => preg_match('/^[a-f0-9]{32}\.(pdf|jpe?g|png|webp)$/i', (string) ($s['floor_plan'] ?? '')) ? (string) $s['floor_plan'] : '',
        ];
    }

    /** One building plan: its floors, built-up area and the cost of the structure with the construction items. */
    private static function building(array $s, int $units, int $upper): array
    {
        $base    = round($units * $s['sqft_per_sqyd'], 2);
        $applies = static fn (array $i, int $f): bool => match ($i['floors']) {
            'ground' => $f === 0,
            'upper'  => $f > 0,
            'top'    => $f === $upper,
            default  => true,
        };

        $floors = [];
        for ($f = 0; $f <= $upper; $f++) {
            $sqft = $base;
            $adds = [];
            foreach ($s['items'] as $i) {
                if ($i['charge'] === 'area' && $i['value'] > 0 && $applies($i, $f)) {
                    $sqft += $i['value'];
                    $adds[] = $i['name'];
                }
            }
            $floors[] = ['name' => (self::FLOOR_NAMES[$f] ?? ('Floor ' . $f)) . ' floor', 'base_sqft' => $base, 'adds' => $adds, 'sqft' => round($sqft, 2)];
        }
        $charges = [];
        foreach ($s['items'] as $i) {
            if ($i['charge'] === 'area' || $i['value'] <= 0) {
                continue;
            }
            $on = array_filter($floors, static fn ($f) => $applies($i, $f), ARRAY_FILTER_USE_KEY);
            if ($on === []) {
                continue;
            }
            $amount = match ($i['charge']) {
                'per_sqft'  => array_sum(array_column($on, 'sqft')) * $i['value'],
                'per_floor' => count($on) * $i['value'],
                default     => $i['value'],
            };
            $charges[] = ['id' => $i['id'], 'name' => $i['name'], 'amount' => round($amount, 2)];
        }
        $builtUp = round(array_sum(array_column($floors, 'sqft')), 2);

        return ['floors' => $floors, 'built_up_sqft' => $builtUp, 'construction' => round($builtUp * $s['build_rate'], 2), 'charges' => $charges];
    }

    /**
     * The price of the house, line by line. Choices outside the settings (an option, extra or goods that does not exist,
     * too many floors or rooms) are clamped or ignored, so the server never charges for something the admin did not offer.
     *
     * @param float $plotRate rate per sq. yd for this plot (slabs applied)
     * @param int   $units    billable sq. yd of the plot
     */
    public static function quote(array $settings, float $plotRate, int $units, array $selection): array
    {
        $s     = self::clean($settings);
        $sel   = self::selection($selection);
        $upper = min($sel['floors'], $s['max_upper_floors']);
        $b     = self::building($s, $units, $upper);

        $plans = [];
        for ($n = 0; $n <= $s['max_upper_floors']; $n++) {
            $p = self::building($s, $units, $n);
            $plans[] = ['floors' => $n, 'built_up_sqft' => $p['built_up_sqft'], 'amount' => round($p['construction'] + array_sum(array_column($p['charges'], 'amount')), 2)];
        }

        $options = [];
        // Legacy selections keep their single material charge; new designs choose materials per floor.
        $choicesByFloor = $sel['floor_options'] === [] ? [-1 => $sel['options']] : $sel['floor_options'];
        foreach ($choicesByFloor as $floor => $choices) {
            if ($floor > $upper) {
                continue;
            }
            foreach ($s['groups'] as $g) {
                if (!self::availableOnFloor($g, max(0, $floor), $s['rooms'], $sel['floor_additions'][max(0, $floor)] ?? [])) continue;
                $pick = $choices[$g['id']] ?? '';
                foreach ($g['options'] as $o) {
                    if ($o['id'] === $pick) {
                        $options[] = ['group_id' => $g['id'], 'group' => $g['name'], 'option_id' => $o['id'], 'label' => $o['label'], 'price' => $o['price'],
                            'floor' => $floor >= 0 ? (self::FLOOR_NAMES[$floor] ?? ('Floor ' . $floor)) . ' floor' : ''];
                    }
                }
            }
        }
        $extras = [];
        foreach ($s['extras'] as $e) {
            $qty = min($e['max_qty'], max(0, (int) ($sel['extras'][$e['id']] ?? 0)));
            if ($qty > 0) {
                $extras[] = ['id' => $e['id'], 'name' => $e['name'], 'qty' => $qty, 'price' => $e['price'], 'total' => round($qty * $e['price'], 2)];
            }
        }

        // Rooms: a floor the buyer has not set has the included number, and they can go down to none; goods are charged per room they are chosen for.
        $rooms = [];
        foreach ($s['rooms'] as $r) {
            $goods = [];
            foreach ($r['brands'] as $brand) {
                foreach ($brand['goods'] as $g) {
                    $goods[$g['id']] = $g + ['brand' => $brand['name']];
                }
            }
            foreach ($b['floors'] as $f => $floor) {
                if (!self::availableOnFloor($r, $f, [], $sel['floor_additions'][$f] ?? [])) continue;
                $list  = $sel['rooms'][$r['id']][$f] ?? null;
                $count = $list === null ? $r['included'] : min($r['max'], count($list));
                $list  = $list ?? [];
                $added = max(0, $count - $r['included']);
                $line  = ['room_id' => $r['id'], 'room' => $r['name'], 'floor' => $floor['name'], 'count' => $count, 'added' => $added,
                          'added_total' => round($added * $r['extra_price'], 2), 'chosen' => [], 'total' => 0.0];
                for ($n = 0; $n < $count; $n++) {
                    foreach (array_unique($list[$n] ?? []) as $gid) {
                        if (isset($goods[$gid])) {
                            $line['chosen'][] = ['room_no' => $n + 1] + $goods[$gid];
                        }
                    }
                }
                $line['total'] = round($line['added_total'] + array_sum(array_column($line['chosen'], 'price')), 2);
                if ($count > 0) {
                    $rooms[] = $line;
                }
            }
        }

        $subtotal = round($b['construction'] + array_sum(array_column($b['charges'], 'amount')) + array_sum(array_column($options, 'price'))
            + array_sum(array_column($extras, 'total')) + array_sum(array_column($rooms, 'total')), 2);

        $taxes = [];
        foreach ($s['taxes'] as $t) {
            if ($t['rate'] > 0) {
                $taxes[] = ['code' => $t['type'], 'name' => self::TAX_TYPES[$t['type']], 'percent' => $t['rate'], 'amount' => round($subtotal * $t['rate'] / 100, 2)];
            }
        }
        $taxTotal = round(array_sum(array_column($taxes, 'amount')), 2);
        $plotCost = round($units * $plotRate, 2);

        return [
            'units'              => $units,
            'plot_rate'          => $plotRate,
            'plot_cost'          => $plotCost,
            'upper_floors'       => $upper,
            'floors'             => $b['floors'],
            'built_up_sqft'      => $b['built_up_sqft'],
            'build_rate'         => $s['build_rate'],
            'construction'       => $b['construction'],
            'charges'            => $b['charges'],
            'plans'              => $plans,
            'options'            => $options,
            'extras'             => $extras,
            'rooms'              => $rooms,
            'construction_total' => $subtotal,
            'taxes'              => $taxes,
            'tax_total'          => $taxTotal,
            'total'              => round($plotCost + $subtotal + $taxTotal, 2),
            'selection'          => ['floors' => $upper, 'options' => $sel['options'], 'floor_options' => $sel['floor_options'], 'floor_additions' => $sel['floor_additions'], 'extras' => $sel['extras'], 'rooms' => $sel['rooms'], 'floor_plan' => $sel['floor_plan']],
        ];
    }
}
