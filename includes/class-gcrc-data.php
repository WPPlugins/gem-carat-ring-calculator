<?php
/**
 * Gemological and Ring Size Reference Data.
 *
 * @package Gem_Carat_Ring_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Provides filterable reference datasets for gemstones, cut shapes, and ring sizes.
 *
 * @since 1.0.0
 */
class GCRC_Data {

	/**
	 * Retrieve supported gemstones and their Specific Gravity (SG) values.
	 *
	 * @since 1.0.0
	 * @return array<string, array{label: string, sg: float}>
	 */
	public static function get_gemstones() {
		$gemstones = array(
			'diamond'       => array(
				'label' => __( 'Diamond', 'gem-carat-ring-calculator' ),
				'sg'    => 3.52,
			),
			'sapphire_ruby' => array(
				'label' => __( 'Sapphire / Ruby', 'gem-carat-ring-calculator' ),
				'sg'    => 4.00,
			),
			'emerald'       => array(
				'label' => __( 'Emerald', 'gem-carat-ring-calculator' ),
				'sg'    => 2.72,
			),
			'moissanite'    => array(
				'label' => __( 'Moissanite', 'gem-carat-ring-calculator' ),
				'sg'    => 3.22,
			),
			'quartz'        => array(
				'label' => __( 'Quartz / Amethyst / Citrine', 'gem-carat-ring-calculator' ),
				'sg'    => 2.65,
			),
		);

		/**
		 * Filters the list of gemstones available in the carat estimator.
		 *
		 * @since 1.0.0
		 * @param array<string, array{label: string, sg: float}> $gemstones Gemstones keyed by slug.
		 */
		return apply_filters( 'gcrc_gemstones', $gemstones );
	}

	/**
	 * Retrieve supported cut shapes and their gemological shape factors.
	 *
	 * @since 1.0.0
	 * @return array<string, array{label: string, factor: float, is_round: bool}>
	 */
	public static function get_cut_shapes() {
		$shapes = array(
			'round'    => array(
				'label'    => __( 'Round Brilliant', 'gem-carat-ring-calculator' ),
				'factor'   => 0.0061,
				'is_round' => true,
			),
			'oval'     => array(
				'label'    => __( 'Oval', 'gem-carat-ring-calculator' ),
				'factor'   => 0.0062,
				'is_round' => false,
			),
			'cushion'  => array(
				'label'    => __( 'Cushion', 'gem-carat-ring-calculator' ),
				'factor'   => 0.00815,
				'is_round' => false,
			),
			'emerald'  => array(
				'label'    => __( 'Emerald / Octagon', 'gem-carat-ring-calculator' ),
				'factor'   => 0.0092,
				'is_round' => false,
			),
			'pear'     => array(
				'label'    => __( 'Pear', 'gem-carat-ring-calculator' ),
				'factor'   => 0.00615,
				'is_round' => false,
			),
			'princess' => array(
				'label'    => __( 'Princess / Square', 'gem-carat-ring-calculator' ),
				'factor'   => 0.0083,
				'is_round' => false,
			),
		);

		/**
		 * Filters the list of cut shapes available in the carat estimator.
		 *
		 * @since 1.0.0
		 * @param array<string, array{label: string, factor: float, is_round: bool}> $shapes Cut shapes keyed by slug.
		 */
		return apply_filters( 'gcrc_cut_shapes', $shapes );
	}

	/**
	 * Retrieve the international ring size conversion chart (US 3 to US 13.5).
	 *
	 * @since 1.0.0
	 * @return array<int, array<string, string>>
	 */
	public static function get_ring_sizes() {
		$sizes = array(
			array(
				'us'            => '3',
				'uk'            => 'F',
				'eu'            => '44',
				'jp'            => '4',
				'in'            => '4',
				'diameter'      => '14.1',
				'circumference' => '44.2',
			),
			array(
				'us'            => '3.5',
				'uk'            => 'G',
				'eu'            => '45.5',
				'jp'            => '5',
				'in'            => '5',
				'diameter'      => '14.5',
				'circumference' => '45.5',
			),
			array(
				'us'            => '4',
				'uk'            => 'H',
				'eu'            => '47',
				'jp'            => '7',
				'in'            => '7',
				'diameter'      => '14.9',
				'circumference' => '46.8',
			),
			array(
				'us'            => '4.5',
				'uk'            => 'I',
				'eu'            => '48',
				'jp'            => '8',
				'in'            => '8',
				'diameter'      => '15.3',
				'circumference' => '48.0',
			),
			array(
				'us'            => '5',
				'uk'            => 'J 1/2',
				'eu'            => '49',
				'jp'            => '9',
				'in'            => '9',
				'diameter'      => '15.7',
				'circumference' => '49.3',
			),
			array(
				'us'            => '5.5',
				'uk'            => 'K 1/2',
				'eu'            => '50.5',
				'jp'            => '10',
				'in'            => '10',
				'diameter'      => '16.1',
				'circumference' => '50.6',
			),
			array(
				'us'            => '6',
				'uk'            => 'L 1/2',
				'eu'            => '52',
				'jp'            => '11',
				'in'            => '12',
				'diameter'      => '16.5',
				'circumference' => '51.9',
			),
			array(
				'us'            => '6.5',
				'uk'            => 'M 1/2',
				'eu'            => '53',
				'jp'            => '13',
				'in'            => '13',
				'diameter'      => '16.9',
				'circumference' => '53.1',
			),
			array(
				'us'            => '7',
				'uk'            => 'N 1/2',
				'eu'            => '54',
				'jp'            => '14',
				'in'            => '14',
				'diameter'      => '17.3',
				'circumference' => '54.4',
			),
			array(
				'us'            => '7.5',
				'uk'            => 'O 1/2',
				'eu'            => '56',
				'jp'            => '15',
				'in'            => '16',
				'diameter'      => '17.7',
				'circumference' => '55.7',
			),
			array(
				'us'            => '8',
				'uk'            => 'P 1/2',
				'eu'            => '57',
				'jp'            => '16',
				'in'            => '17',
				'diameter'      => '18.1',
				'circumference' => '57.0',
			),
			array(
				'us'            => '8.5',
				'uk'            => 'Q 1/2',
				'eu'            => '58',
				'jp'            => '17',
				'in'            => '18',
				'diameter'      => '18.5',
				'circumference' => '58.3',
			),
			array(
				'us'            => '9',
				'uk'            => 'R 1/2',
				'eu'            => '60',
				'jp'            => '18',
				'in'            => '20',
				'diameter'      => '18.9',
				'circumference' => '59.5',
			),
			array(
				'us'            => '9.5',
				'uk'            => 'S 1/2',
				'eu'            => '61',
				'jp'            => '19',
				'in'            => '21',
				'diameter'      => '19.4',
				'circumference' => '60.8',
			),
			array(
				'us'            => '10',
				'uk'            => 'T 1/2',
				'eu'            => '62',
				'jp'            => '20',
				'in'            => '22',
				'diameter'      => '19.8',
				'circumference' => '62.1',
			),
			array(
				'us'            => '10.5',
				'uk'            => 'U 1/2',
				'eu'            => '63',
				'jp'            => '22',
				'in'            => '23',
				'diameter'      => '20.2',
				'circumference' => '63.4',
			),
			array(
				'us'            => '11',
				'uk'            => 'V 1/2',
				'eu'            => '65',
				'jp'            => '23',
				'in'            => '25',
				'diameter'      => '20.6',
				'circumference' => '64.6',
			),
			array(
				'us'            => '11.5',
				'uk'            => 'W 1/2',
				'eu'            => '66',
				'jp'            => '24',
				'in'            => '26',
				'diameter'      => '21.0',
				'circumference' => '65.9',
			),
			array(
				'us'            => '12',
				'uk'            => 'Y',
				'eu'            => '67',
				'jp'            => '25',
				'in'            => '27',
				'diameter'      => '21.4',
				'circumference' => '67.2',
			),
			array(
				'us'            => '12.5',
				'uk'            => 'Z',
				'eu'            => '68',
				'jp'            => '26',
				'in'            => '29',
				'diameter'      => '21.8',
				'circumference' => '68.5',
			),
			array(
				'us'            => '13',
				'uk'            => 'Z + 1',
				'eu'            => '70',
				'jp'            => '27',
				'in'            => '30',
				'diameter'      => '22.2',
				'circumference' => '69.7',
			),
			array(
				'us'            => '13.5',
				'uk'            => 'Z + 2',
				'eu'            => '71',
				'jp'            => '28',
				'in'            => '31',
				'diameter'      => '22.6',
				'circumference' => '71.0',
			),
		);

		/**
		 * Filters the international ring size chart.
		 *
		 * @since 1.0.0
		 * @param array<int, array<string, string>> $sizes Ring size conversion rows.
		 */
		return apply_filters( 'gcrc_ring_sizes', $sizes );
	}

	/**
	 * Retrieve selectable ring size standards for input and settings.
	 *
	 * @since 1.0.0
	 * @return array<string, array{label: string, field: string, suffix: string}>
	 */
	public static function get_ring_systems() {
		return array(
			'us' => array(
				'label'  => __( 'US / Canada', 'gem-carat-ring-calculator' ),
				'field'  => 'us',
				'suffix' => '',
			),
			'uk' => array(
				'label'  => __( 'UK / Australia', 'gem-carat-ring-calculator' ),
				'field'  => 'uk',
				'suffix' => '',
			),
			'eu' => array(
				'label'  => __( 'EU / ISO', 'gem-carat-ring-calculator' ),
				'field'  => 'eu',
				'suffix' => '',
			),
			'jp' => array(
				'label'  => __( 'Japan', 'gem-carat-ring-calculator' ),
				'field'  => 'jp',
				'suffix' => '',
			),
			'in' => array(
				'label'  => __( 'India', 'gem-carat-ring-calculator' ),
				'field'  => 'in',
				'suffix' => '',
			),
			'mm' => array(
				'label'  => __( 'Inner Diameter (mm)', 'gem-carat-ring-calculator' ),
				'field'  => 'diameter',
				'suffix' => ' mm',
			),
		);
	}
}
