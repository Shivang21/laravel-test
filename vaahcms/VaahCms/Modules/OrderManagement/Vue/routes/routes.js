let routes= [];

import dashboard from "./vue-routes-dashboard";
import customers from "./vue-routes-customers";
import products from "./vue-routes-products";
import orders from "./vue-routes-orders";
routes = routes.concat(dashboard);
routes = routes.concat(customers);
routes = routes.concat(products);
routes = routes.concat(orders);

export default routes;
