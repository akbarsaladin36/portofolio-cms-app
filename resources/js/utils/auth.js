import Cookies from 'js-cookie'

const TOKEN_KEY = 'token'
const USER_DATA_KEY = 'auth'

export function getToken() {
    return Cookies.get(TOKEN_KEY)
}

export function setToken(token, expiresIn = 86400) {
    const expires = new Date(new Date().getTime() + expiresIn * 1000)
    Cookies.set(TOKEN_KEY, token, { expires, secure: true, sameSite: 'strict' })
    
}

export function removeToken() {
    Cookies.remove(TOKEN_KEY)
}

export function setUserData(userData, expiresIn = 86400) {
  const expires = new Date(new Date().getTime() + expiresIn * 1000)
  Cookies.set(USER_DATA_KEY, JSON.stringify(userData), {
    expires,
    secure: true,
    sameSite: 'lax'
  })
}

export function getUserData() {
  const userData = Cookies.get(USER_DATA_KEY)
  return userData ? JSON.parse(userData) : null
}

export function removeUserData() {
  Cookies.remove(USER_DATA_KEY)
}

export function isAuthenticated() {
    return !!getToken()
}