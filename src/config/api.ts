// Server endpoints for the mobile app.
//
// Defaults point at the local XAMPP machine (192.168.100.42).
// For the hosted build, set at build time:
//   EXPO_PUBLIC_API_URL=https://<php-domain>.up.railway.app/api
//   EXPO_PUBLIC_ASSETS_URL=https://<php-domain>.up.railway.app/assets
// (Expo loads EXPO_PUBLIC_* from .env files or the shell environment.)

const DEFAULT_API = 'http://192.168.100.42/PROJECT/api';
const DEFAULT_ASSETS = 'http://192.168.100.42/PROJECT/assets';

export const API_BASE = (process.env.EXPO_PUBLIC_API_URL || DEFAULT_API).replace(/\/+$/, '');
export const ASSETS_BASE = (process.env.EXPO_PUBLIC_ASSETS_URL || DEFAULT_ASSETS).replace(/\/+$/, '');
export const UPLOADS_BASE = `${ASSETS_BASE}/uploads`;
