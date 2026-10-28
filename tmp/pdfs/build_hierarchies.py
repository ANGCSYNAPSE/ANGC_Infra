from pathlib import Path
import re, html, json
from reportlab.pdfgen import canvas
from reportlab.lib.colors import HexColor
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import Paragraph
from reportlab.lib.styles import ParagraphStyle
from pypdf import PdfReader

ROOT = Path(__file__).resolve().parents[2]
OUT = ROOT / 'output/pdf'
OUT.mkdir(parents=True, exist_ok=True)

def plain(s):
    return html.unescape(re.sub('<[^>]*>', '', s)).strip()

def read_reference(name):
    source = (ROOT / 'docs' / name).read_text(encoding='utf-8')
    sections = []
    for part in re.split(r'<h1>', source)[1:]:
        title, body = part.split('</h1>', 1)
        rows = []
        for level, content in re.findall(r'<div class="row l(\d)">(.*?)</div>', body, re.S):
            number = re.search(r'<span class="no">(.*?)</span>', content, re.S).group(1)
            label = re.sub(r'^.*?<span class="no">.*?</span>', '', content, flags=re.S)
            rows.append([int(level), plain(number), plain(label)])
        sections.append({'title': plain(title), 'rows': rows})
    return sections

panel = read_reference('panel-hierarchy-v4.html')
admin = read_reference('admin-hierarchy-v2.html')

def replace(section, number, text):
    matches = [r for r in section['rows'] if r[1] == number]
    assert len(matches) == 1, (section['title'], number)
    matches[0][2] = text

def branch(section, prefix, items):
    rows = section['rows']
    indices = [i for i,r in enumerate(rows) if r[1] == prefix or r[1].startswith(prefix+'.')]
    assert indices, prefix
    rows[min(indices):max(indices)+1] = [[n.count('.'), n, t] for n,t in items]

def add_after(section, prefix, items):
    indices = [i for i,r in enumerate(section['rows']) if r[1] == prefix or r[1].startswith(prefix+'.')]
    pos = max(indices)+1
    section['rows'][pos:pos] = [[n.count('.'),n,t] for n,t in items]

# The reference supplies the hierarchy structure; current active code supplies changes.
entry = panel[0]
replace(entry,'1.1','Home, About, Projects, Nivara Grand project details')
replace(entry,'1.2','Contact form, site-visit / inquiry request, FAQ')
branch(entry,'1.4',[
 ('1.4','Buy -> checkout-first account setup'),
 ('1.4.1','Enter basic contact details -> provisional Investor account'),
 ('1.4.2','Select project / property -> purchase flow'),
 ('1.4.3','Complete Profile link -> set password and finish account details'),
 ('1.4.4','Request a fresh completion link when needed')])
replace(entry,'2.1','Broker referral link (br) -> Broker registration; fee follows the company setting (0 = free)')
replace(entry,'7.9','Active member (3) / company-member statuses (6, 7) -> eligible actions unlocked; feature conditions still apply')

purchase = [
 ('3.1','Purchase - Nivara Grand'),
 ('3.1.1','Select an accessible project -> project details, availability and price'),
 ('3.1.2','Choose what to buy [only if the project offers both Plot and Housing]'),
 ('3.1.3','Plot purchase'),
 ('3.1.3.1','Choose plot size -> choose an available plot number'),
 ('3.1.3.2','Open plot picker / layout map -> inspect plot -> confirm selection'),
 ('3.1.3.3','Inspect area, facing, road / surroundings and corner details where provided'),
 ('3.1.3.4','Only saleable inventory can be selected; closed phases and withheld plots are unavailable'),
 ('3.1.3.5','Price uses the selected plot area in sq. yd and the project rate'),
 ('3.1.4','Housing purchase [only if Housing is offered]'),
 ('3.1.4.1','Select house type -> view floor plan -> choose an available house'),
 ('3.1.4.2','Review plot size, configuration, built-up area and rental information where configured'),
 ('3.1.4.3','Review plot land cost + construction cost, including configured construction GST'),
 ('3.1.5','Select Payment Plan'),
 ('3.1.5.1','Plot: offered plans may include Full Payment, Part Payment, Company Instalment and 90 Days'),
 ('3.1.5.2','Eligibility, initial amount, instalments, interest and fees follow project plan settings'),
 ('3.1.5.3','Plot Staged Plan [only if enabled] -> stage, share, due time and amount'),
 ('3.1.5.3.1','Default template: 10% earnest + 30% at 30, 60 and 90 days; saved settings take precedence'),
 ('3.1.5.4','Housing Milestone Plan -> construction stage, share, due time and amount'),
 ('3.1.5.4.1','Default: 10% agreement, 40% registry / DPC, 22.5% first slab, 22.5% second slab, 5% possession'),
 ('3.1.5.4.2','First stage at checkout; subsequent stages appear in the payment schedule'),
 ('3.1.6','Review amount summary'),
 ('3.1.6.1','Basic price, eligible discount, credit note, TDS, admin fee and amount payable'),
 ('3.1.6.2','Apply / remove RoI discount code and Credit Note code where eligible'),
 ('3.1.6.3','Registry charges [where configured]'),
 ('3.1.6.3.1','EDC = selected area x EDC rate per sq. yd'),
 ('3.1.6.3.2','Maintenance = configured amount and period'),
 ('3.1.6.3.3','Single / double PLC = configured percentage of plot basic cost (house: land cost)'),
 ('3.1.6.3.4','These charges are paid at registry, outside the online payment stages'),
 ('3.1.7','Proceed to Payment -> review selected project, plot / house and price'),
 ('3.1.7.1','Confirm the project selection and accept Terms & Conditions'),
 ('3.1.7.2','First payment: Razorpay -> cards, UPI, net banking or wallets; displayed charges apply'),
 ('3.1.7.3','Credit note covers the whole payable amount -> confirm without an online payment'),
 ('3.1.7.4','Checkout holds the selected inventory; payment outcome / verification updates its state'),
 ('3.1.8','Remaining payments -> Dashboard -> Submit Payment Details -> Accounts verification'),
 ('3.1.9','Verification / outstanding-dues checks apply before a purchase is accepted')]
for sec in panel[1:]:
    branch(sec,'3.1',purchase)
    replace(sec,'1.6.2','Late-payment penalty, days overdue and applicable charges [only if overdue and enabled]')
    replace(sec,'1.6.5','Pay with Income -> select income records -> submit request [only if admin enabled]')
    replace(sec,'1.12.3','Request Withdrawal -> select eligible income records, meet minimum, choose verified bank, add comments')
    replace(sec,'1.3','Featured project banner and project-specific purchase information')
    replace(sec,'3.2.3','Order History: Sale ID, Role, area / quantity, Project, Payments, Billed, Paid, Balance, Status')
    replace(sec,'3.2.9','TDS [where applicable]: submit challan number, date, scan and bank receipt / view submission')
    # Do not present the hidden standalone Payments link as a sidebar item.
    add_after(sec,'3.2',[
      ('3.3','Payment ledger (available screen; standalone Payments sidebar item is currently hidden)'),
      ('3.3.1','Summary: Total billed, Cleared by Accounts, Awaiting verification, Amount left / due'),
      ('3.3.2','Each sale -> newest payment -> expand earlier payments'),
      ('3.3.3','Entries: date, amount, mode, status, running cleared amount and proof'),
      ('3.3.4','Status: Under verification -> Details verified / awaiting bank -> Verified, or Rejected'),
      ('3.3.5','Pay outstanding balance; view available proof / receipt and rejection reason')])
    for r in sec['rows']:
        if 'Self Purchased Units card' in r[2]: r[2]='Self-purchase quantity / area card (project-specific units)'
        if "Team's Purchased Units card" in r[2]: r[2]="* Team purchase quantity / area card (project-specific units)"
        if '1%, paid separately' in r[2]: r[2]=r[2].replace('1%, paid separately','applicable rate, paid separately')
broker=panel[2]
add_after(broker,'3.1.6', [('3.1.6.4','Legacy Broker registration credit [only if an eligible earlier registration fee was paid]')])

a=admin[0]
replace(a,'1.2','Featured project: availability and sold quantity / area in the project-specific unit')
replace(a,'1.9.2','Plan filter: configured payment-plan categories / All Plans')
branch(a,'2.1',[
 ('2.1','Add Project / Edit Project'),
 ('2.1.1','Project name, total layout area and access'),
 ('2.1.2','Project Type: Plot, Housing, or both'),
 ('2.1.3','Plot financial settings'),
 ('2.1.3.1','Basic selling price, inaugural discount and offered price per sq. yd'),
 ('2.1.3.2','Shared project percentage and minimum withdrawal'),
 ('2.1.4','Additional Charges - paid at registry'),
 ('2.1.4.1','EDC per sq. yd, maintenance amount and period'),
 ('2.1.4.2','Single and double PLC percentages; plot inventory selects the applicable PLC'),
 ('2.1.5','Plot Payment Plan (staged) [only if offered]'),
 ('2.1.5.1','Stage label, percentage, due days and displayed timeline; shares total 100%'),
 ('2.1.6','House Types [only if Housing selected]'),
 ('2.1.6.1','Type name, plot size, floor-plan image'),
 ('2.1.6.2','Plot cost: fixed amount or area x rate per sq. yd'),
 ('2.1.6.3','Construction cost: fixed amount or built-up area x rate per sq. ft'),
 ('2.1.6.4','Construction GST, cost note, configuration, construction area and plot dimensions'),
 ('2.1.6.5','Rentable units, rental range and rental ROI note'),
 ('2.1.7','Housing Payment Stages -> stage label, percentage, due days and timeline'),
 ('2.1.8','Khasra mapping; address, city, state, PIN, country and map URL'),
 ('2.1.9','Description, 3D map / embed and project images -> save configuration')])
branch(a,'2.2',[
 ('2.2','All Projects'),
 ('2.2.1','Project cards -> sales progress, area / quantity and pricing'),
 ('2.2.2','View Details -> project overview, configured inventory / pricing and gallery'),
 ('2.2.3','Edit project configuration; change project status'),
 ('2.2.4','Open Payment Plans to configure the project purchase plans')])
branch(a,'2.4',[
 ('2.4','Plot Inventory - Plot / Housing projects'),
 ('2.4.1','Select project -> Available, Held, Booked, Sold and map status'),
 ('2.4.2','Inventory list'),
 ('2.4.2.1','Filters: project, status, block, khasra, size and search'),
 ('2.4.2.2','Inspect plot / house number, size, facing, holder / sale and hold expiry'),
 ('2.4.2.3','Edit inventory, release eligible holds, delete eligible available inventory'),
 ('2.4.2.4','Free expired checkout holds (30-minute hold period)'),
 ('2.4.2.5','Assign khasra to a plot-number range; export inventory CSV'),
 ('2.4.3','Map view -> layout, plot status, fit view and plot numbers'),
 ('2.4.4','Release Phases'),
 ('2.4.4.1','Create phase (name / notes) -> assign plots'),
 ('2.4.4.2','Open / close phase; move plots or withhold them from sale'),
 ('2.4.4.3','Download phase schedule template; delete eligible phase'),
 ('2.4.5','Map & Schedule'),
 ('2.4.5.1','Import traced geometry JSON -> import official schedule CSV'),
 ('2.4.5.2','Review provisional areas / differences; test-area mode where needed'),
 ('2.4.5.3','Remove map / revert test areas through the provided controls'),
 ('2.4.6','Add / Edit Plot or House'),
 ('2.4.6.1','Project, plot number, size, block, khasra, facing and road width'),
 ('2.4.6.2','Plot kind, corner flag, PLC (none / single / double)'),
 ('2.4.6.3','House type [for housing inventory]; availability follows inventory and phase rules'),
 ('2.4.7','Bulk Add / Import'),
 ('2.4.7.1','Generate numbered plots using block, start number, count, size, padding and facing'),
 ('2.4.7.2','Download CSV template -> import inventory -> review result')])
add_after(a,'2.4',[
 ('2.5','Payment Plans (opened from the project configuration)'),
 ('2.5.1','Select project -> choose panels -> add or edit a plan'),
 ('2.5.2','Code, member-facing name, tab caption, order and Offered toggle'),
 ('2.5.3','Paid today: calculation method, amount, minimum and quantity bands'),
 ('2.5.4','The rest: repayment method, instalment count, frequency and due dates'),
 ('2.5.5','Charges: interest and admin-fee configuration'),
 ('2.5.6','Rules: quantity bounds, discount basis, overdue days and ROI multiplier'),
 ('2.5.7','Preview what a member would pay -> save')])
replace(a,'3.12.7.10','Pay with Income permission / Adjust Income -> Pending Payment -> Apply Adjustment')
replace(a,'5.1.1','Cards: Total Sales, sold quantity / area, Total Billed, Completed')
replace(a,'14.2.2','Per-plan discounts where supported; values follow the selected project configuration')

# Qualify configurable figures and retain hierarchy distinctions without making live-data claims.
for doc in (panel,admin):
    for sec in doc:
        for row in sec['rows']:
            row[2]=row[2].replace('★','*').replace('↳','').replace('—','-').replace('–','-').replace('‑','-')
            row[2]=row[2].replace('→','->').replace('₹','INR ').replace('“','"').replace('”','"').replace('’',"'")
            row[1]=row[1].replace('–','-')

pdfmetrics.registerFont(TTFont('Segoe','C:/Windows/Fonts/segoeui.ttf'))
pdfmetrics.registerFont(TTFont('SegoeBold','C:/Windows/Fonts/segoeuib.ttf'))
W,H=595.276,841.89
LEFT=28; RIGHT=W-28; BOTTOM=35
INK=HexColor('#1b1f24'); MUTED=HexColor('#5f6b7a'); BLUE=HexColor('#1d4ed8'); LINE=HexColor('#cfd6df')
style=ParagraphStyle('row',fontName='Segoe',fontSize=9.1,leading=12.4,textColor=INK)
bold=ParagraphStyle('root',parent=style,fontName='SegoeBold',fontSize=10.5,leading=14)

def render(doc,stem,kind):
    path=OUT/(stem+'.pdf')
    c=canvas.Canvas(str(path),pagesize=(W,H)); c.setTitle('Nivara Grand - '+kind+' Hierarchy'); c.setAuthor('Nivara Grand')
    pages=0; y=0; active=''; compact=False
    def footer():
        c.setStrokeColor(LINE); c.line(LEFT,28,RIGHT,28)
        c.setFont('Segoe',7); c.setFillColor(MUTED)
        c.drawString(LEFT,16,'Nivara Grand | Code-based hierarchy | 27 October 2026')
        c.drawRightString(RIGHT,16,str(pages))
    def newpage(title,first=False):
        nonlocal pages,y,active
        if pages: footer(); c.showPage()
        pages+=1; active=title
        y=H-73
        if first:
            c.setFillColor(MUTED); c.setFont('SegoeBold',8)
            c.drawString(LEFT,H-30,'NIVARA GRAND  /  '+kind.upper())
            c.setFillColor(INK); c.setFont('SegoeBold',15)
            c.drawString(LEFT,H-54,title.replace('—','-'))
            c.setFont('Segoe',8.2); c.setFillColor(MUTED)
            c.drawString(LEFT,y,'Nested checklist in screen / action order. Conditions are noted beside each point.')
            y-=14
            c.drawString(LEFT,y,'Configured features and rates may vary by project. This is a code review, not a live-data audit.')
            y-=22
        else: y=H-35
    def row_size(row):
        level,no,label=row
        x=LEFT+10+level*14
        tx=x+14+59
        p=Paragraph(html.escape(label),bold if level==0 else style)
        _,height=p.wrap(RIGHT-tx-9,H)
        return max(height+(2 if compact else 4),16 if level==0 else (14 if compact else 16)),p,x,tx
    for sec in doc:
        compact='Staff Roles' in sec['title']
        newpage(sec['title'],True)
        rows=sec['rows']
        for i,row in enumerate(rows):
            height,p,x,tx=row_size(row)
            need=height
            if i+1<len(rows) and rows[i+1][0]>row[0]:
                need+=row_size(rows[i+1])[0]
                if i+2<len(rows) and rows[i+2][0]>rows[i+1][0]: need+=row_size(rows[i+2])[0]
            if row[0]==0: need+=8
            if y-need<BOTTOM:
                newpage(sec['title'])
            if row[0]==0:
                y-=7
            c.setStrokeColor(LINE); c.setLineWidth(.4)
            c.line(LEFT,y,LEFT,y-height); c.line(RIGHT,y,RIGHT,y-height)
            if row[0]==0: c.line(LEFT,y,RIGHT,y)
            c.setStrokeColor(BLUE); c.setLineWidth(2.4); c.line(LEFT+1,y,LEFT+1,y-height)
            c.setStrokeColor(MUTED); c.setLineWidth(.5); c.rect(x,y-11,6,6,stroke=1,fill=0)
            c.setFillColor(MUTED); c.setFont('SegoeBold' if row[0]==0 else 'Segoe',8.5)
            c.drawString(x+14,y-11,row[1])
            p.drawOn(c,tx,y-height+3)
            y-=height
            if i==len(rows)-1 or rows[i+1][0]==0:
                c.setStrokeColor(LINE); c.setLineWidth(.4); c.line(LEFT,y,RIGHT,y)
    footer(); c.save()
    # Editable companion preserves the same numbered hierarchy.
    parts=['<!doctype html><html><head><meta charset="utf-8"><title>Nivara Grand - '+kind+'</title>',
      '<style>body{font:14px/1.55 "Segoe UI",sans-serif;color:#1b1f24;max-width:860px;margin:30px auto}h1{font-size:23px}.row{padding:3px 10px;border-left:3px solid #1d4ed8}.top{font-weight:bold;background:#f5f7fa;margin-top:12px}.n{display:inline-block;width:90px;color:#5f6b7a}section{page-break-before:always}@media print{body{font-size:11px}section:first-child{page-break-before:auto}}</style></head><body>']
    for sec in doc:
        parts+=['<section><h1>Nivara Grand | '+html.escape(sec['title'])+'</h1>']
        for l,n,t in sec['rows']:
            parts += [f'<div class="row {"top" if l==0 else ""}" style="padding-left:{10+l*22}px">&#9744; <span class="n">{n}</span>{html.escape(t)}</div>']
        parts+=['</section>']
    parts+=['</body></html>']; (OUT/(stem+'.html')).write_text('\n'.join(parts),encoding='utf-8')
    reader=PdfReader(path)
    text='\n'.join(p.extract_text() for p in reader.pages)
    assert 'GSIPL' not in text and 'Desi Fasal' not in text
    assert len(reader.pages)==pages
    assert '(continued)' not in text
    for sec in doc:
        assert text.count(sec['title'].replace('—','-')) == 1
    print(f'{path}: {pages} pages; {sum(len(s["rows"]) for s in doc)} hierarchy points')
    return path

render(panel,'nivara-grand-panel-hierarchy','Member Panel')
render(admin,'nivara-grand-admin-hierarchy','Admin & Staff')
(OUT/'hierarchy-review-notes.md').write_text('''# Nivara Grand hierarchy review

Reviewed against the working-tree code on 27 October 2026, including existing uncommitted changes. No application code was modified for this task. Live database configuration and deployed behavior were not tested.

The two supplied reference PDFs determine the numbered, nested checklist presentation. Existing matching HTML references in docs/ were used as the structural starting point. Reference wording was adapted for Nivara Grand, including current plot/housing setup, price components, milestone plans and conditional access. The hierarchy is a screen/action guide, not an API inventory or an authorization audit.

Primary implementation evidence:
- app/Config/Routes.php: reachable controllers and screens.
- app/Views/layouts/sidemenu.php and settingsnav.php: menu order and role gates. Payments is commented out in the member sidebar; its available screen is described under Property rather than as a visible menu item.
- app/Controllers/AuthController.php; CheckoutController.php; FrontController.php: login, account setup and canonical Nivara Grand public page.
- app/Views/layouts/user_dashboard.php; dashboard.php; dashboard/_staff_dashboard.php: dashboard cards and role-specific work.
- app/Views/projects/createform.php; app/Controllers/ProjectController.php: current create/edit form (both paths use createform), plot/housing configuration and pricing.
- app/Views/properties/purchase.php; app/Controllers/PropertyController.php; app/Services/PurchaseGatewayService.php: selection, review and payment flow.
- app/Services/MilestonePlanService.php: optional plot stages, housing stages and fallback templates. Saved project stages override defaults.
- app/Views/settings/paymentplans.php: configurable plan terms; older reference plan quantities/dates are not presented as universal rules.
- app/Controllers/ProjectPlotController.php; app/Models/ProjectPlotModel.php; app/Views/plots/: inventory, phases, maps, schedule and khasra assignment.
- app/Views/payments/member_ledger.php; app/Controllers/PaymentController.php: ledger and payment processing.
- app/Services/PenaltyService.php: configurable penalty rates rather than a fixed universal percentage.

Other shared areas were cross-checked against route groups, active sidebar entries and available current views: user/profile management, banks, teams, income, withdrawals, registry, credit notes, notifications and settings. Old/dated copies of application files are not treated as active screens.

Editable HTML companions are supplied alongside both PDFs. Rebuild source: tmp/pdfs/build_hierarchies.py.
''',encoding='utf-8')
