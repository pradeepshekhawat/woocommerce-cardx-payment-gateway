(function ($) {

    window.cardxPaymentCallback = function (err, resp) {

        console.log("CardX Response:", resp);

        if (err) {
            console.error(err);
            alert("Payment Failed");
            return;
        }

        let status = (
            resp.pi_response_status ||
            resp.response_status ||
            ""
        ).toLowerCase();

        if (status !== "success") {
            alert("Payment Failed");
            return;
        }

        var orderId =
            resp.pt_customer_value_1 ||
            resp.data_session ||
            cardx.order_id;

            var orderId = parseInt(resp.pt_payment_session, 10);

        $.ajax({

            url: cardx.ajax_url,

            type: "POST",

            dataType: "json",

            data: {

                action: "cardx_complete_payment",

                nonce: cardx.nonce,

                order_id: orderId,

                response: JSON.stringify(resp)

            },

            success: function (res) {

                console.log("AJAX Response:", res);

                if (res.success) {

                    window.location.href = res.data.redirect;

                } else {

                    alert(res.data || "Unable to complete payment.");

                }

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                alert("Server Error");

            }

        });

    };

})(jQuery);