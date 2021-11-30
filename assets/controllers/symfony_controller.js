import { Controller } from 'stimulus';

/*
 * This is an example Stimulus controller!
 *
 * Any element with a data-controller="symfony" attribute will cause
 * this controller to be executed.
  * The name "symfony" comes from the filename:
  * controller means it is stands for controller
 * symfony_controller.js -> "symfony"
 *
 *
 */
export default class extends Controller {
    connect() {
        this.element.textContent = 'Hello Stimulus! Edit me in assets/controllers/symfony_controller.js';
    }
}
