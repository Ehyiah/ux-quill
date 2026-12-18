import { ApiProvider } from '../src/modules/aiAssistant/providers/api';

describe('ApiProvider', () => {
    const originalFetch = global.fetch;

    afterEach(() => {
        global.fetch = originalFetch;
        jest.restoreAllMocks();
    });

    const mockFetch = (body: unknown = { result: 'ok' }) => {
        const fetchMock = jest.fn().mockResolvedValue({
            ok: true,
            status: 200,
            json: async () => body,
        });
        global.fetch = fetchMock as unknown as typeof fetch;
        return fetchMock;
    };

    it('posts to the default endpoint when none is provided', async () => {
        const fetchMock = mockFetch();
        const provider = new ApiProvider();

        await provider.rewrite('Hello', 'formal');

        expect(fetchMock).toHaveBeenCalledTimes(1);
        expect(fetchMock.mock.calls[0][0]).toBe('/_ux/quill/ai-assistant');
    });

    it('posts to the endpoint resolved by the server (sub-directory deployments)', async () => {
        const fetchMock = mockFetch();
        const provider = new ApiProvider({ endpoint: '/app/_ux/quill/ai-assistant' });

        const result = await provider.translate('Bonjour', 'en');

        expect(result).toBe('ok');
        expect(fetchMock.mock.calls[0][0]).toBe('/app/_ux/quill/ai-assistant');
        expect(JSON.parse(fetchMock.mock.calls[0][1].body)).toEqual({
            feature: 'translate',
            text: 'Bonjour',
            targetLang: 'en',
        });
    });

    it('surfaces the server error message', async () => {
        const fetchMock = jest.fn().mockResolvedValue({
            ok: false,
            status: 400,
            json: async () => ({ error: 'The submitted text is too long.' }),
        });
        global.fetch = fetchMock as unknown as typeof fetch;

        const provider = new ApiProvider();

        await expect(provider.summarize('text', 'paragraph')).rejects.toThrow(
            'AI API error: The submitted text is too long.',
        );
    });
});
