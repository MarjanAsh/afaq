/* Runs before first paint: swap the no-js flag and note recording mode (?rec). */
(function (d) {
  var c = d.documentElement.classList;
  c.remove('no-js');
  c.add('js');
  if (/[?&]rec\b/.test(location.search)) c.add('is-rec');
})(document);
