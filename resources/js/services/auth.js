import axios from 'axios';

class AuthService {
    constructor() {
        this.token = localStorage.getItem('token');
        this.user = JSON.parse(localStorage.getItem('user') || 'null');
    }

    async login(credentials) {
        try {
            const response = await axios.post('/api/login', credentials);
            this.setAuthData(response.data.token, response.data.user);
            return response.data;
        } catch (error) {
            throw error.response?.data || error;
        }
    }

    async register(userData) {
        try {
            const response = await axios.post('/api/register', userData);
            this.setAuthData(response.data.token, response.data.user);
            return response.data;
        } catch (error) {
            throw error.response?.data || error;
        }
    }

    async logout() {
        try {
            await axios.post('/api/logout', {}, {
                headers: this.getAuthHeader()
            });
        } finally {
            this.clearAuthData();
        }
    }

    async getUser() {
        try {
            const response = await axios.get('/api/user', {
                headers: this.getAuthHeader()
            });
            return response.data.user;
        } catch (error) {
            throw error.response?.data || error;
        }
    }

    setAuthData(token, user) {
        this.token = token;
        this.user = user;
        localStorage.setItem('token', token);
        localStorage.setItem('user', JSON.stringify(user));
    }

    clearAuthData() {
        this.token = null;
        this.user = null;
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    }

    getAuthHeader() {
        return this.token ? { Authorization: `Bearer ${this.token}` } : {};
    }

    isAuthenticated() {
        return !!this.token;
    }

    getToken() {
        return this.token;
    }

    getCurrentUser() {
        return this.user;
    }
}

export default new AuthService();