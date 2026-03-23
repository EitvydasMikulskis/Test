<?php
	class Math {
		//Properties
		
		private array $ans = [];
		private int $pradinis;

		// Metodai
		
		function __construct(int $start) { // Naudojama kintamuju pritaikymui
			$this->pradinis = $start;
			$this->ans[] = $start;
		}

		function calculate() { // Apskaiciavimas
			$x = $this->ans[0]; 

			while ($x > 1) {
				if ($x % 2 === 0) {
					$x = $x / 2;
				} else {
					$x = $x * 3 + 1;
				}
				$this->ans[] = $x;
			}
		}

		function __destruct() { // Atsakymo spausdinimas
			echo implode("<br>", $this->ans);
		}
		
		function pradinis() {
			print "Pradinis skaicius, su kuriuo prasidės skaičiavimas: " . $this->pradinis . "<br>";
		}
	}
?>
