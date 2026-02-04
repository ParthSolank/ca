import React from 'react'
import { createRoot } from 'react-dom/client'
import { Provider } from 'react-redux'
import store from './store'
import Routes from './routes'
import * as action from './store/actions'

store.dispatch(action.authCheck());

const container = document.getElementById('app');
const root = createRoot(container);
root.render(
    <Provider store={store}>
        <Routes />
    </Provider>
);