import React, {Component} from 'react';
import {getOffers} from "../api/restApi";

class Offer extends Component {
    state = {
        offers: []
    };


// guard to state if not mounted, no manip about state compo obj error
    _isMounted = false;

    componentWillUnmount = () => {
        this._isMounted = false;
    };

    componentDidMount = async () => {
        this._isMounted = true;
        if (this._isMounted) {

            const offerResp = await getOffers(this.props.offerId);
            if(offerResp !== false){
                this.setState({offers : offerResp});
            }
        }
    };

    render() {
        return (
            <div>
                <table className="table w-full">
                    <thead>
                    <tr>
                        <th>Offer</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Creation Datetime</th>
                        <th>Stores</th>
                    </tr>
                    </thead>
                    <tbody>
                        {
                            this.state.offers.length > 0 && this.state.offers.map((offer,index)=> {
                                return ( <tr className="" id={index}>
                                    <td>{offer.id}</td>
                                    <td>{offer.name}</td>
                                    <td>{offer.description}</td>
                                    <td>{offer.createDatetime && new Intl.DateTimeFormat("en-US", {
                                            year: "numeric",
                                            month: "long",
                                            day: "2-digit"
                                        }).format(new Date(offer.createDatetime))}</td>
                                    <td>
                                        {offer?.stores?.length > 0 && offer?.stores.map((store, idx) => {
                                            return (<React.Fragment><p><a href={"/store/"+store.id}>{store.name}</a></p></React.Fragment>)
                                        })
                                        }
                                            </td>
                                </tr>);
                            })
                        }

                    </tbody>
                </table>
            </div>
        )
    }
}

export default Offer;
