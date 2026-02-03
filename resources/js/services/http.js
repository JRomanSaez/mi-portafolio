import axios from 'axios'

const http = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
})

/** Cliente sin Content-Type para subidas FormData (el navegador pone multipart + boundary) */
export const httpUpload = axios.create({
    baseURL: '/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
    },
})

export default http
