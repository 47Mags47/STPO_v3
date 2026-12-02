import { ref } from 'vue';
import { http as inertiaHttp } from '@inertiajs/vue3';

let activeRequests = 0;

// Реактивное состояние, чтобы оверлеи, смонтированные позже старта запроса,
// всё равно увидели актуальный статус загрузки
const isLoading = ref(false);

export const httpLoading = {
    isLoading,
    onStart: null,
    onFinish: null,
};

function startRequest() {
    activeRequests += 1;

    if (activeRequests === 1) {
        isLoading.value = true;
        httpLoading.onStart?.();
    }
}

function finishRequest() {
    activeRequests = Math.max(0, activeRequests - 1);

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
            // Оставляем строку как есть (например, HTML или plain text)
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
            value.forEach((item, index) => formData.append(`${key}[${index}]`, item));
            return;
        }

        formData.append(key, value);
    });

    return formData;
}

async function request(method, url, options = {}) {
    const { data, params, headers, ...rest } = options;
    const socketId = window.socketId?.();

    startRequest();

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
        finishRequest();
    }
}

export const http = {
    request,

    get: (url, options = {}) => request('get', url, options),

    post: (url, data, options = {}) => request('post', url, { ...options, data }),

    put: (url, data, options = {}) => request('put', url, { ...options, data }),

    patch: (url, data, options = {}) => request('patch', url, { ...options, data }),

    delete: (url, options = {}) => request('delete', url, options),

    postForm: (url, data, options = {}) => request('post', url, { ...options, data: toFormData(data) }),
};
