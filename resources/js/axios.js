import axios from 'axios';

axios.defaults.baseURL = 'http://127.0.0.1:8000';
axios.defaults.withCredentials = true; // penting untuk session login (cookie)
axios.defaults.withXSRFToken = true;
axios.defaults.headers.common['Accept'] = 'application/json';

export default axios;
