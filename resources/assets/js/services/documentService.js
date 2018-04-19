import Http from '../Http'
import * as action from '../store/actions'

export function store(fields) {
    return dispatch => (
        new Promise((resolve, reject) => {
            Http.post('api/document', fields)
                .then(res => {
                    //dispatch(action.createDocument(res.data));
                    return resolve(res.data);
                })
                .catch(err => {
                    const statusCode = err.response.status;
                    const data = {
                        error: err.response.data.message,
                        statusCode,
                    };
                    return reject(data);
                })
        })
    )
}

export function data(page_size, page, sorted, filtered) {
    return dispatch => (
        new Promise((resolve, reject) => {
            Http.get('api/document?page_size=' + page_size + '&page=' + (page + 1) + '&sorted=' + JSON.stringify(sorted) + '&filtered=' + JSON.stringify(filtered))
                .then(res => {
                    return resolve(res.data);
                })
                .catch(err => {
                    const statusCode = err.response.status;
                    const data = {
                        error: err.response.data.message,
                        statusCode,
                    };
                    return reject(data);
                })
        })
    )
}

export function featchData(id) {
    return dispatch => (
        new Promise((resolve, reject) => {
            Http.get('../api/document/' + id)
                .then(res => {
                    return resolve(res.data);
                })
                .catch(err => {
                    const statusCode = err.response.status;
                    const data = {
                        error: err.response.data.error,
                        statusCode,
                    };
                    return reject(data);
                })
        })
    )
}

export function update(fields, id) {
    return dispatch => (
        new Promise((resolve, reject) => {
            Http.put('../api/document/' + id, fields)
                .then(res => {
                    return resolve(res.data);
                })
                .catch(err => {
                    const statusCode = err.response.status;
                    const data = {
                        error: err.response.data.message,
                        statusCode,
                    };
                    return reject(data);
                })
        })
    )
}