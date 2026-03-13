define([
    'jquery',
    'Magento_Checkout/js/model/quote'
], function ($, quote) {
    'use strict';

    return function (originalSave) {
        return function (paymentData, messageContainer) {
            let isSubscribed = $('[name="checkoutConfig[subscribe_newsletter]"]').is(':checked');

            if (!paymentData['extension_attributes']) {
                paymentData['extension_attributes'] = {};
            }
            paymentData['extension_attributes']['subscribe_newsletter'] = isSubscribed;

            return originalSave(paymentData, messageContainer);
        };
    };
});
