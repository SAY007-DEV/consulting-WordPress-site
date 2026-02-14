<?php
namespace MascotCoreFinclix\Lib;

/**
 * interface Mascot_Core_Finclix_Interface_PostType
 * @package MascotCoreFinclix\Lib;
 */
interface Mascot_Core_Finclix_Interface_PostType {
	/**
	 * Returns PT Key
	 * @return string
	 */
	public function getPTKey();

	/**
	 * It registers custom post type
	 */
	public function register();
}