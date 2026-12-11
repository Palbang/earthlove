function getCookie(name)
{
  var prefix = name + "=";
  var cookieStartIndex = document.cookie.indexOf(prefix);
  if (cookieStartIndex == -1) return null;
  var cookieEndIndex = document.cookie.indexOf(";", cookieStartIndex + prefix.length);
  if (cookieEndIndex == -1) cookieEndIndex = document.cookie.length;
  return unescape(document.cookie.substring(cookieStartIndex + prefix.length, cookieEndIndex));
}

var name = getCookie("user")
if (!name)
{
	n = prompt("Welcome to THE SCIENTIST. Members: Enter your e-mail address to access article. First-time visitors: Enter your e-mail address to register. ", "");
  if(n) window.location = "/asp/checkvaliduser.asp?redir=" + document.location + "&EMail=" + n;
  else window.location = document.referrer; //"/homepage.htm";
}

