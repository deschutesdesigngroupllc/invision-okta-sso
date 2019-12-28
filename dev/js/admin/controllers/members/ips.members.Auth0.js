;( function($, _, undefined){
    "use strict";

    ips.controller.register('auth0.admin.members.Auth0', {

        initialize: function () {
            this.on( 'click', "[data-action='disassociateAccount']", this.disassociateAccount );
        },

        /**
         * Event handler for disassociating an account
         *
         * @param 	{event} 	e 	Event object
         * @returns {void}
         */
        disassociateAccount: function (e) {

            // Get account item
            var item = $( e.currentTarget );

            // Show confirmation
            ips.ui.alert.show( {
                type: 'confirm',
                icon: 'warn',
                message: ips.getString('auth0_member_button_disassociate_confirm'),
                callbacks: {
                    ok: function () {
                        ips.getAjax()( '?app=auth0&module=settings&controller=users&do=disassociate&wasConfirmed=1&id=' + item.attr('data-itemID') );
                    }
                }
            });
        }
    });
}(jQuery, _));