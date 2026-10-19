const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync('public/assets/js/user-admin-actions.js', 'utf8');

function client(responses) {
    const calls = [];
    const input = { name: 'csrf', value: 'old' };
    const context = { window: {}, document: { querySelectorAll: () => [input] },
        fetch: async (url, options) => {
            calls.push({ url, options });
            const [status, data] = responses.shift();
            return { status, ok: status < 400, json: async () => data };
        }
    };
    vm.runInNewContext(source, context);
    const api = context.window.UserAdminActions;
    api.init('csrf', 'old', '/token');
    return { api, calls, input };
}

test('a stale token is refreshed once and later reminders use the rotated token', async () => {
    const { api, calls, input } = client([
        [403, {}], [200, { csrf: { csrf_hash: 'fresh' } }],
        [200, { status: 'success', csrf: 'next' }], [200, { status: 'success', csrf: 'last' }]
    ]);
    await api.post('/reminder', { email: 'member@example.test' });
    await api.post('/reminder', { email: 'member@example.test' });
    assert.equal(calls.length, 4);
    assert.equal(JSON.parse(calls[2].options.body).csrf, 'fresh');
    assert.equal(JSON.parse(calls[3].options.body).csrf, 'next');
    assert.equal(input.value, 'last');
});

test('a server failure is never retried because mail might already have been sent', async () => {
    const { api, calls } = client([[500, { message: 'Failed', csrf: 'next' }]]);
    await assert.rejects(api.post('/reminder', {}), /Failed/);
    assert.equal(calls.length, 1);
    assert.equal(api.hash, 'next');
});

test('credit note and edit responses update the shared token', () => {
    const { api, input } = client([]);
    api.sync({ csrf: 'credit-note-token' });
    assert.equal(input.value, 'credit-note-token');
    api.sync({ csrfHash: 'edit-token' });
    assert.equal(api.hash, 'edit-token');
});
