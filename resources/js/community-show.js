let shareButton = document.getElementById('share-button');

shareButton.addEventListener('click', function () {
    const currentPage = window.location.href
    const userId = shareButton.dataset.userId;
    let link = `${currentPage}/referredBy?user=${userId}`;
    navigator.clipboard.writeText(link);

    // Alert the copied text
    alert("Copied the text: " + link);
});
