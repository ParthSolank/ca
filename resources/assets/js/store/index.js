import { applyMiddleware, createStore, compose } from 'redux'
import logger from 'redux-logger'
import RootReducer from './reducers'
import { thunk } from 'redux-thunk'
import { persistReducer, persistStore } from 'redux-persist'
import storage from 'redux-persist/lib/storage'

const persistConfig = {
  key: 'root',
  storage,
}

const persistedReducer = persistReducer(persistConfig, RootReducer)

const store = createStore(
  persistedReducer,
  compose(
    applyMiddleware(thunk, logger),
  )
);
persistStore(store);
export default store;