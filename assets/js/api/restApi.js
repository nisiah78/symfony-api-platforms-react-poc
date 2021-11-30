import {endpoints} from "./endpoints";
import CONFIG from "../config/globalConfig";

import Cookies from 'universal-cookie';

/**
 *
 * @returns {Promise<*|any>}
 */
const getToken = async ()=> {
    const cookies = new Cookies();
let token = cookies.get("token");
    if(token === "" || token === undefined){
        token = await Login(CONFIG.userTest , CONFIG.passTest);
    }
    return token;
};

/**
 *
 */
export const Login = async (username, password) => {
    let url = endpoints.login;

    try {
        const pndRqst = await fetch(url, {
            method: "POST",
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
            },
            body: JSON.stringify({username: username, password: password}), // it is important to stringify the payload since it is json
        });

        if (!pndRqst.ok) {
            return await pndRqst.json();
        }

        const resp = pndRqst.ok && pndRqst.json();
        let rsp = await resp;
        if (rsp.token !== undefined) {

            let today = new Date();
            today.setHours(today.getHours() + 1);

            const cookies = new Cookies();
            cookies.set('token', rsp.token, {expires : today, path: '/',httpOnly : true, secure: true});
            return rsp.token;
        }
    } catch (e) {
        return false;
    }
};

/**
 *
 * function to get partner(s) informations from api
 *
 * @param partnerId<number | undefined>
 *
 */
export const getPartners = async (partnerId) => {
    let url = endpoints.partner;

    if(partnerId !== undefined){
        url += "/"+partnerId;
    }

    let token = await getToken();
    if(token === false){
        throw new Error("Invalid access token");
    }
    try {
        const pndRqst = await fetch(url, {
            method: "GET",
            headers: {
                Accept: "application/json",
                "Authorization": "Bearer "+token,
            },
        });

        if (!pndRqst.ok) {
            return false;
        }

        const resp = pndRqst.ok && pndRqst.json();
        let rsp = await resp;
        return rsp;
    } catch (e) {
        return false;
    }
};

/**
 *
 * function to get offer(s) informations from api
 *
 * @param offerId<number | undefined>
 *
 */
export const getOffers = async (offerId) => {
    let url = endpoints.offer;

    if(offerId !== undefined){
        url += "/"+offerId;
    }

    // get the token from the api auth
    let token = await getToken();
    if(token === false){
        throw new Error("Invalid access token");
    }
    try {
        // use ApiSauce or similar to code less, this is to show how asynchronous call work
        const pndRqst = await fetch(url, {
            method: "GET",
            headers: {
                Accept: "application/json",
                "Authorization": "Bearer "+token,
            },
        });

        if (!pndRqst.ok) {
            return false;
        }

        const resp = pndRqst.ok && pndRqst.json();
        let rsp = await resp;
        return rsp;
    } catch (e) {
        return false;
    }
};

/**
 *
 * function to get store(s) informations from api
 *
 * @param storeId<number | undefined>
 *
 */
export const getStores = async (storeId) => {
    let url = endpoints.store;

    if(storeId !== undefined){
        url += "/"+storeId;
    }

    // get the token from the api auth
    let token = await getToken(); // api call
    if(token === false){
        throw new Error("Invalid access token");
    }
    try {
        const pndRqst = await fetch(url, {
            method: "GET",
            headers: {
                Accept: "application/json",
                "Authorization": "Bearer "+token,
            },
        });

        if (!pndRqst.ok) {
            return false;
        }

        // parse response if jon to return the data json object
        const resp = pndRqst.ok && pndRqst.json();
        let rsp = await resp;
        return rsp;
    } catch (e) {
        return false;
    }
};
