const offerButton = document.querySelector('[data-open-product-offer]');
const offerDialog = document.querySelector('.kkm-offer-dialog');

if (offerButton && offerDialog) {
    offerButton.addEventListener('click', () => offerDialog.showModal());
}
