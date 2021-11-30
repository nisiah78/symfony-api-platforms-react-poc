import React, {Component} from 'react';
import { getStores} from "../api/restApi";

class Store extends Component {
    state = {
        stores: []
    };


// guard to state if not mounted, no manip about state compo obj error
    _isMounted = false;

    componentWillUnmount = () => {
        this._isMounted = false;
    };

    componentDidMount = async () => {
        this._isMounted = true;
        if (this._isMounted) {

            const storeResp = await getStores(this.props.storeId);
            if(storeResp !== false){
                this.setState({stores : storeResp});
            }
        }
    };

    render() {
        return (
            <div>
                <table className="table w-full">
                    <thead>
                    <tr>
                        <th>Store</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Offers</th>
                    </tr>
                    </thead>
                    <tbody>
                    {
                        this.state.stores.length > 0 && this.state.stores.map((store,index)=> {
                            return ( <tr className="" id={index}>
                                <td>{store.id}</td>
                                <td>{store.name}</td>
                                <td>{store.addresse}</td>
                                <td>
                                    {store?.offers?.length > 0 && store?.offers.map((offer, idx) => {
                                        return (<React.Fragment><p><a href={"/offer/"+offer.id}>{offer.name}</a></p></React.Fragment>)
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

export default Store;
