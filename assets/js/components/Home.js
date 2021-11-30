import React, {Component} from 'react';
import {
    BrowserRouter as Router,
    Route,
    Switch,
    Link
} from 'react-router-dom';
import Partner from "./Partner";
import Offer from "./Offer";
import Store from "./Store";

class Home extends Component {

    render() {
        return (
            <React.Fragment>
                <div>
                    <nav className="navbar navbar-expand-lg navbar-dark bg-dark">
                        <a className={"navbar-brand"} href={"/partner"} > Partner 5asec</a>
                        <div className="collapse navbar-collapse" id="navbarText">
                            <ul className="navbar-nav mr-auto">
                                <li className="nav-item">
                                    <a  className={"nav-link"} href={"/offer"} > Offers </a>
                                </li>
                                <li className="nav-item">
                                    <a className={"nav-link text-black"} href={"/store"} > Stores </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
                <Router>
                    <Switch>
                        <Route
                            path={'/partner/:partnerId?'}
                            render={(props) => {
                                return <Partner partnerId={props.match.params.partnerId}/>;
                            }}
                        />
                        <Route
                            path={'/offer/:offerId?'}
                            render={(props) => {
                                return <Offer offerId={props.match.params.offerId}/>;
                            }}
                        /> <Route
                            path={'/store/:offerId?'}
                            render={(props) => {
                                return <Store storeId={props.match.params.storeId}/>;
                            }}
                        />

                    </Switch>
                </Router>
            </React.Fragment>
        )
    }
}

export default Home;
