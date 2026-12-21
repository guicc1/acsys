$( function(){

    var loading = $("div.loading");
    
    let dotCount = 0;
    setInterval(function() {
      dotCount = (dotCount + 1) % 4;
      $('span#load-text').text('Loading' + '.'.repeat(dotCount));
    }, 500);
});