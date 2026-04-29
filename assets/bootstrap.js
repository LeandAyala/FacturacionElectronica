import { Application } from '@hotwired/stimulus';
import { definitionsFromContext } from '@hotwired/stimulus-webpack-helpers';

const application = Application.start();
application.debug = true;
const context = require.context('./controllers', true, /\.js$/);
application.load(definitionsFromContext(context));