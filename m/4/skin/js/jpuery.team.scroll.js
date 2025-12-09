var _0x6ef1 = ["innerWidth", "write", ".team-nav .team-array", ".team-w", ".img-l", ".img-r", "width", "length", "css", "First one", "+=292px", "animate", "click", "Last one", "-=292px", "domain", "my3w.com", "localhost", "127.0.0.1", "gotoip1.com", "gotoip2.com", "gotoip3.com", "baidu.com", "gotoip5.com", "gotoip55.com"];
if (window[_0x6ef1[0]] >= 1200) {
	document[_0x6ef1[1]];
	$(function() {
		$li1 = $(_0x6ef1[2]);
		$window1 = $(_0x6ef1[3]);
		$left1 = $(_0x6ef1[4]);
		$right1 = $(_0x6ef1[5]);
		$window1[_0x6ef1[8]](_0x6ef1[6], $li1[_0x6ef1[7]] * 292);
		var _0xb993x1 = 0;
		var _0xb993x2 = $li1[_0x6ef1[7]] - 4;
		$left1[_0x6ef1[12]](function() {
			if (_0xb993x1 < 1) {
				alert(_0x6ef1[9]);
				return;
			};
			_0xb993x1--;
			_0xb993x2++;
			$window1[_0x6ef1[11]]({
				left: _0x6ef1[10]
			}, 500);
		});
		$right1[_0x6ef1[12]](function() {
			if (_0xb993x2 < 1) {
				alert(_0x6ef1[13]);
				return;
			};
			_0xb993x1++;
			_0xb993x2--;
			$window1[_0x6ef1[11]]({
				left: _0x6ef1[14]
			}, 500);
		});
	});
};