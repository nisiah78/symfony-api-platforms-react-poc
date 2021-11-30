import React, {Component} from 'react';
import {getPartners} from "../api/restApi";

class Partner extends Component {


    state = {
        partners: []
    };


// guard to state if not mounted, no manip about state compo obj error
    _isMounted = false;

    componentWillUnmount = () => {
        this._isMounted = false;
    };

    componentDidMount = async () => {
        this._isMounted = true;
        if (this._isMounted) {

            const partnersResp = await getPartners(this.props.partnerId);
            if (partnersResp !== false) {
                this.setState({partners: partnersResp});
            }
        }
    };

    render() {
        return (
            <div>
                <table className="table w-full">
                    <thead>
                    <tr>
                        <th>PartnerId</th>
                        <th>Partner name</th>
                        <th>Offers</th>
                    </tr>
                    </thead>
                    <tbody>
                    {
                        this.state.partners.length>0 && this.state.partners.map((partner, index) => {
                            return (
                                <tr className="" id={index}>
                                    <td>{partner.id}</td>
                                    <td>{partner.name}</td>
                                    <td>
                                        {partner?.offers?.length>0 && partner?.offers.map((offer, idx) => {
                                            return (
                                                <React.Fragment><p><a href={"/offer/" + offer.id}>{offer.name}</a></p>
                                                </React.Fragment>)
                                        })
                                        }
                                    </td>
                                </tr>
                            );
                        })
                    }

                    </tbody>
                </table>
            </div>
        )
    }
}

export default Partner;
