export function initToast() {

    $(document).ready(function() {
        instancieToast();
    });

    function instancieToast() {
        $('div.toast.show').each(function() {
            const toast = bootstrap.Toast.getOrCreateInstance(this);
            setTimeout(function() {
                    toast.hide();
                },
                3000
            );
        });
    }

    function showToast(type, title, content) {
        $('.toast.fade').removeClass('bg-danger bg-info bg-warning bg-success').removeClass('hide');
        $('.toast.fade').addClass('bg-'+type).addClass('show');
        $('.toast.fade strong').html(title);
        $('.toast.fade .toast-body').html(content);

        instancieToast();
    }    
}
