import CONFIG from "../config/globalConfig";

const BASE_POINT = CONFIG.apiHost+"/api/";

// use enum also can be applied to provide the config
export const endpoints = {
    login: BASE_POINT + "login",
    offer: BASE_POINT + "offers",
    partner: BASE_POINT + "partners",
    store: BASE_POINT + "stores",
};

export default endpoints;
