
import { ref } from 'vue';
import { http as inertiaHttp } from '@inertiajs/vue3';

let activeRequests = 0;

const isLoading = ref(false);
const requests = ref({});

export const httpLoading = {
    isLoading,
    requests,
    onStart: null,
    onFinish: null,
};

function startRequest(id) {
    activeRequests++;

    requests.value[id] = (requests.value[id] ?? 0) + 1;

    if (activeRequests === 1) {
        isLoading.value = true;
        httpLoading.onStart?.();
    }
}

function finishRequest(id) {
    activeRequests = Math.max(0, activeRequests - 1);

    if (requests.value[id] > 1) {
        requests.value[id]--;
    } else {
        delete requests.value[id];
    }

    if (activeRequests === 0) {
        isLoading.value = false;
        httpLoading.onFinish?.();
    }
}

function parseResponse(response) {
    let data = response.data;

    if (typeof data === 'string' && data.length > 0) {
        try {
            data = JSON.parse(data);
        } catch {
            // Оставляем строку как есть
        }
    }

    return { ...response, data };
}

function toFormData(data) {
    if (data instanceof FormData)
        return data;

    const formData = new FormData();

    Object.entries(data ?? {}).forEach(([key, value]) => {
        if (value === undefined || value === null)
            return;

        if (Array.isArray(value)) {
            value.forEach((item, index) => {
                formData.append(`${key}[${index}]`, item);
            });

            return;
        }

        formData.append(key, value);
    });

    return formData;
}

async function request(method, url, options = {}) {
    const {
        data,
        params,
        headers,
        requestId = `${method}:${url}`,
        ...rest
    } = options;

    const socketId = window.socketId?.();

    startRequest(requestId);

    try {
        const response = await inertiaHttp.getClient().request({
            method,
            url,
            data,
            params,
            headers: {
                Accept: 'application/json',
                ...(socketId ? { 'X-Socket-ID': socketId } : {}),
                ...headers,
            },
            ...rest,
        });

        return parseResponse(response);
    } catch (error) {
        if (error?.response)
            error.response = parseResponse(error.response);

        throw error;
    } finally {
        finishRequest(requestId);
    }
}

const http = {
    request,

    get: (url, options = {}) =>
        request('get', url, options),

    post: (url, data, options = {}) =>
        request('post', url, { ...options, data }),

    put: (url, data, options = {}) =>
        request('put', url, { ...options, data }),

    patch: (url, data, options = {}) =>
        request('patch', url, { ...options, data }),

    delete: (url, options = {}) =>
        request('delete', url, options),

    postForm: (url, data, options = {}) =>
        request('post', url, {
            ...options,
            data: toFormData(data),
        }),
};

globalThis.http = http
