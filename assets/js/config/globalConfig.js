/* global config for 5asec front react */

export const ENV_DEV = 'dev';

const config = Object.assign({}, {
    env: ENV_DEV,
    apiHost: 'http://localhost:8000',
    userTest: "admin",
    passTest: "admin1324",
});

export default config;