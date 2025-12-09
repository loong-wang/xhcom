<?php
	require_once $ardeBase->path( 'lib/Page.php' );
	
	class ArdeAppPage extends ArdeHtmlPage {
		var $title = '';
		
		/**
		 * @var string relative path from this page's folder to the root of the app
		 */
		
		var $app;
		

		var $main_center = false;
		
		private $leftButtons;
		
		
		

		function __construct( ArdeApp $app ) {
			$this->inHead = new ArdeJobPrinter();
			$this->inList = new ArdeJobPrinter();
			$this->app = $app;
		}

		protected function printInLangCont( ArdePrinter $p ) {}
		
		public $subTitle = 'Website Statistics';
		
		
		protected function getTitle() {
			return $this->title;
		}
		
		protected function printInHtmlHead( ArdePrinter $p ) {
			parent::printInHtmlHead( $p );
			$p->pl( '<link rel="stylesheet" href="'.$this->app->baseUrl( $this->getToRoot(), 'css/main.css' ).'" />' );
			if( $this->isRightToLeft() ) {
				$p->pl( '<link rel="stylesheet" href="'.$this->app->baseUrl( $this->getToRoot(), 'css/main_rtl.css' ).'" />' );
			}
			$this->inHead->flush( $p );
		}
		
		protected function hasDoublePadBody() {
			return false;
		}
		
		protected function isRightToLeft() {
			return false;
		}
		
		protected function hasList() {
			return false;
		}
		
		protected function printInList( ArdePrinter $p ) {} 
		
		protected function getTopButtons() {
			return array();
		}
		
		protected function getToRoot() {
			return '.';
		}
		
		protected function getSelectedTopButton() {
			return -1;
		}
		
		protected function getLeftButtons() {
			return array(); 
		}
		
		protected function getSelectedLeftButton() {
			return -1;
		}
		
		protected function hasLangCont() {
			return false;
		}
		
		protected function printHeader( ArdePrinter $p ) {
			if( $this->hasLangCont() ) {
				
			}
			
			$p->pl( '	<div id="top_bar">' );
			$p->pl( '		<div id="top_bar_inside">' );
			$p->pl( '			<div class="clear"></div>' );
			
		
			
			$topButtons = $this->getTopButtons();
			if( count( $topButtons ) ) {
			;
			}
			$p->rel();
			$p->pl( '			<div class="clear"></div>' );
			$p->pl( '		</div>' );
			$p->pl( '	</div>', 0 );

			$this->leftButtons = $this->getLeftButtons();
			if( count( $this->leftButtons ) ) {
				$p->pl( '<table id="top_cont" cellpadding="0" cellspacing="0" border="0">' );
				$p->pl( '<tr>' );
				$p->pl( '	<td id="left_col">' );
				$p->pl( '		<ul class="nav">', 1 );
				foreach( $this->leftButtons as $i => $button ) {
					$p->pn( '<li '.($this->getSelectedLeftButton()==$i?'class="selected" ':'').'>' );
					if( $this->getSelectedLeftButton() != $i ) $p->pn( '<a href="'.$button[1].'">' );
					$p->pn( $button[0] );
					if( $this->getSelectedLeftButton() != $i ) $p->pn( '</a>' );
					$p->pl( '</li>' );
				}
				$p->rel();
				$p->pl( '		</ul>' );
				$p->pl( '	</td>' );
				$p->pl( '	<td id="main" class="'.($this->hasDoublePadBody()?'pad_double':'pad_std').'"'.($this->main_center?' style="text-align:center;"':'').'>', 1 );
			} else {
				$p->pl( '<div id="main" class="'.($this->hasDoublePadBody()?'pad_double':'pad_std').'">', 1 );
			}
		}
		
		
			
			
			
			
			
		
		protected function printFooter( ArdePrinter $p ) {
			$p->relnl();
			if( count( $this->leftButtons ) ) {
				$p->pl( '	</td>' );
				$p->pl( '</tr></table>' );
			} else {
				$p->pl( '</div>' );
			}
			$p->rel();
			$p->pl( '	<div lang="en-US" xml:lang="en-US" id="footer">' );
			$p->pn( '		<div class="inside">', 1 );
			$this->printInFooter( $p );
			$p->rel();
			$p->pl( '		</div>' );
			$p->pl( '		<div class="break"></div>' );
			$p->pl( '	</div>' );
		}
		
		
		
		protected function printInFooter( ArdePrinter $p ) {}
		
		
	}
?>