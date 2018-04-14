import {applyMiddleware,createStore,compose} from 'redux'
import logger from 'redux-logger'
import RootReducer from './reducers'
import ReduxThunk from 'redux-thunk'
import {persistReducer, persistStore} from 'redux-persist'


const store = createStore(
    RootReducer,
    compose(
        applyMiddleware(ReduxThunk,logger),
        //persistReducer()
    )
);
persistStore(store);
export default store;