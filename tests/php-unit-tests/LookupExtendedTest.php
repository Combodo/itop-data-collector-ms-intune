<?php

namespace UnitTestFiles\Test;

use LookupTable;
use PHPUnit\Framework\TestCase;
use RestClient;
use Utils;

require_once (__DIR__.'/AbstractCollectorTestCase.php');
require_once(APPROOT.'/core/parameters.class.inc.php');
require_once(APPROOT.'/core/utils.class.inc.php');
require_once(APPROOT.'/core/collector.class.inc.php');
require_once(APPROOT.'/core/orchestrator.class.inc.php');
require_once(APPROOT.'/core/lookuptable.class.inc.php');
require_once(APPROOT.'core/restclient.class.inc.php');
require_once(APPROOT.'/collectors/src/LookuptableExtended.class.inc.php');


class LookupExtendedTest extends TestCase
{
	private $oRestClient;
	private $oLookupTable;
	private $oMockedLogger;

	public function setUp(): void
	{
		parent::setUp();

		$this->oRestClient = $this->createMock(RestClient::class);

		LookupTable::SetRestClient($this->oRestClient);

		$this->oMockedLogger = $this->createMock("UtilsLogger");
		Utils::MockLog($this->oMockedLogger, LOG_DEBUG);

	}

	public function tearDown(): void
	{
		parent::tearDown();

	}

	/*
 * test function lookup from class LookupTable
 * */
	public function LookupProvider()
	{
		return [
			'normal' => [
				'aFirstLine' => ["primary_key", "name", "osfamily_id", "osversion_id"],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "61",
						"fields" => [
							"osfamily_id" => "Microsoft Windows 10",
							"osversion_id" => "10.0.19044",
						],
					],
					'OSVersion::62' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "62",
						"fields" => [
							"osfamily_id" => "Microsoft Windows 10",
							"osversion_id" => "10.0.19045",
						],
					],
				],
				'aLineData' => ["1", "test_normal", 'Microsoft Windows 10', "10.0.19044"],
				'aLookupFields' => ["osfamily_id", "osversion_id"],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => false,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_FIND,
				'sExpectedErrorType' => '',
				'sExpectedErrorMessage' => '',
				'sExpectedValue' => 61,
			],
			'casesensitive_true' => [
				'aFirstLine' => ["primary_key", "name", "osfamily_id", "osversion_id"],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "61",
						"fields" => [
							"osfamily_id" => "Microsoft Windows 10",
							"osversion_id" => "10.0.19044",
						],
					],
				],
				'aLineData' => ["1", "test_normal", 'Microsoft Windows 10', "10.0.19044"],
				'aLookupFields' => ["osfamily_id", "osversion_id"],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => true,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_FIND,
				'sExpectedErrorType' => '',
				'sExpectedErrorMessage' => '',
				'sExpectedValue' => 61,
			],
			'casesensitive_true_error' => [
				'aFirstLine' => ["primary_key", "name", "osfamily_id", "osversion_id"],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "61",
						"fields" => [
							"osfamily_id" => "microsoft Windows 10",
							"osversion_id" => "10.0.19044",
						],
					],
				],
				'aLineData' => ["1", "test_normal", 'Microsoft Windows 10', "10.0.19044"],
				'aLookupFields' => ["osfamily_id", "osversion_id"],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => true,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_NOT_FIND,
				'sExpectedErrorType' => LOG_WARNING,
				'sExpectedErrorMessage' => 'No mapping found with key: \'Microsoft Windows 10_10.0.19044\', \'osversion_id\' will be set to zero.',
				'sExpectedValue' => 61,
			],
			"error_fieldNotFound_dontIgnoreMappingError" => [
				'aFirstLine' => ["primary_key", "name", "osfamily_id", "osversion_id"],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "61",
						"fields" => [
							"osfamily_id" => "Microsoft Windows 10",
							"osversion_id" => "10.0.19044",
						],
					],
				],
				'aLineData' => ["1", "test_normal", 'Microsoft Windows 10', "10.0.190445"],
				'aLookupFields' => ["osfamily_id", "osversion_id"],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => false,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_NOT_FIND,
				'sExpectedErrorType' => LOG_WARNING,
				'sExpectedErrorMessage' => 'No mapping found with key: \'microsoft windows 10_10.0.190445\', \'osversion_id\' will be set to zero.',
				'sExpectedValue' => 2,
			],
			"error_fieldNotFound_ignoreMappingError" => [
				'aFirstLine' => ["primary_key", "name", "osfamily_id", "osversion_id"],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						"message" => "",
						"class" => "OSVersion",
						"key" => "61",
						"fields" => [
							"osfamily_id" => "Microsoft Windows 10",
							"osversion_id" => "10.0.19044",
						],
					],
				],
				'aLineData' => ["1", "test_normal", 'Microsoft Windows 10', "10.0.190445"],
				'aLookupFields' => ["osfamily_id", "osversion_id"],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => false,
				'bIgnoreMappingErrors' => true,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_FIND,
				'sExpectedErrorType' => LOG_DEBUG,
				'sExpectedErrorMessage' => 'No mapping found with key: \'microsoft windows 10_10.0.190445\', \'osversion_id\' will be set to zero.',
				'sExpectedValue' => "10.0.190445",
			],
			'emptyfield' => [
				'aFirstLine' => ['primary_key', 'name', 'osfamily_id', 'osversion_id'],
				'aData' => [
					'OSVersion::61' => [
						'code' => 0,
						'message' => '',
						'class' => 'OSVersion',
						'key' => '61',
						'fields' => [
							'osfamily_id' => 'Microsoft Windows 10',
							'osversion_id' => '10.0.19044',
						],
					],
				],
				'aLineData' => ['1', 'test_normal', 'Microsoft Windows 10', ''],
				'aLookupFields' => ['osfamily_id', 'osversion_id'],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => true,
				'bCaseSensitive' => false,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => false,
				'sExpectedErrorType' => '',
				'sExpectedErrorMessage' => '',
				'sExpectedValue' => 61,
			],
		];
	}

	/**
	 * @dataProvider LookupProvider
	 */
	public function testExtendedLookupWorksAsLookup($aFirstLine, $aData, $aLineData, $aLookupFields, $sDestField, $iFieldIndex, $bSkipIfEmpty, $bCaseSensitive, $bIgnoreMappingErrors, $sExpectedRes, $sExpectedErrorType, $sExpectedErrorMessage, $sExpectedValue)
	{

		$this->oRestClient->expects($this->exactly(2))
			->method('Get')
			->withConsecutive(
				['OSVersion', 'SELECT OSVersion WHERE osfamily_id = "Microsoft Windows 10"', 'osfamily_id,osversion_id', 0],
				['OSVersion', 'SELECT OSVersion', 'osfamily_id,osversion_id', 0]
			)
			->willReturnOnConsecutiveCalls(
				[
					'code' => 0,
					'objects' => $aData,
				],
				[
					'code' => 0,
					'objects' => $aData,
				]
			);
		$this->oLookupTable = new \LookupTableExtended('SELECT OSVersion WHERE osfamily_id = "Microsoft Windows 10"', $aLookupFields, $bCaseSensitive, $bIgnoreMappingErrors);
		$sOQL = 'SELECT OSVersion';
		$this->oLookupTable->SetAllDataInItop($sOQL, $aLookupFields);

		if ($sExpectedErrorType != '') {
			$this->oMockedLogger->expects($this->once())
				->method('Log')
				->with($sExpectedErrorType, $sExpectedErrorMessage) ;
		}

		$this->oLookupTable->Lookup($aFirstLine, $aLookupFields, $sDestField, 0);
		$sRes = $this->oLookupTable->Lookup($aLineData, $aLookupFields, $sDestField, 1, $bSkipIfEmpty);

		$this->assertEquals($sExpectedRes, $sRes);

		if ($sRes === \LookupTableExtended::LOOKUP_FIND) {
			$this->assertEquals($sExpectedValue, $aLineData[$iFieldIndex]);
		}
	}

	/*
	 * test function lookup from class LookupTable
	 * */
	public function LookupExtendedProvider()
	{
		return [
			'ExtendedSpecificity_notfound_with this filter_but_exists_in_DB' => [
				'aFirstLine' => ['primary_key', 'name', 'osfamily_id', 'osversion_id'],
				'aDataFiltered' => [], // No data in filtered query
				'aDataGlobal' => [
					'OSVersion::61' => [
						'code' => 0,
						'message' => '',
						'class' => 'OSVersion',
						'key' => '61',
						'fields' => [
							'osfamily_id' => 'Linux',
							'osversion_id' => '10.0.19044',
						],
					],
				],
				'aLineData' => ['1', 'test_normal', 'Microsoft Windows 10', '10.0.19044'],
				'aLookupFields' => ['osversion_id'],
				'sDestField' => 'osversion_id',
				'iFieldIndex' => 3,
				'bSkipIfEmpty' => false,
				'bCaseSensitive' => false,
				'bIgnoreMappingErrors' => false,
				'sExpectedRes' => \LookupTableExtended::LOOKUP_NOT_FIND_BUT_PRESENT,
				'sExpectedErrorType' => LOG_DEBUG,
				'sExpectedErrorMessage' => "No mapping found with key: '10.0.19044', 'osversion_id' will be set to zero. But key is present in iTop",
				'sExpectedValue' => 61,
			],
		];
	}

	/**
	 * @dataProvider LookupExtendedProvider
	 */
	public function testExtendedLookup($aFirstLine, $aDataFiltered, $aDataGlobal, $aLineData, $aLookupFields, $sDestField, $iFieldIndex, $bSkipIfEmpty, $bCaseSensitive, $bIgnoreMappingErrors, $sExpectedRes, $sExpectedErrorType, $sExpectedErrorMessage, $sExpectedValue)
	{

		$this->oRestClient->expects($this->exactly(2))
			->method('Get')
			->withConsecutive(
				['OSVersion', 'SELECT OSVersion WHERE osfamily_id = "Microsoft Windows 10"', 'osversion_id', 0],
				['OSVersion', 'SELECT OSVersion', 'osversion_id', 0]
			)
			->willReturnOnConsecutiveCalls(
				[
					'code' => 0,
					'objects' => $aDataFiltered,
				],
				[
					'code' => 0,
					'objects' => $aDataGlobal,
				]
			);
		$this->oLookupTable = new \LookupTableExtended('SELECT OSVersion WHERE osfamily_id = "Microsoft Windows 10"', $aLookupFields, $bCaseSensitive, $bIgnoreMappingErrors);
		$sOQL = 'SELECT OSVersion';
		$this->oLookupTable->SetAllDataInItop($sOQL, $aLookupFields);

		if ($sExpectedErrorType !== '') {
			$this->oMockedLogger->expects($this->once())
				->method('Log')
				->with($sExpectedErrorType, $sExpectedErrorMessage);
		}

		$this->oLookupTable->Lookup($aFirstLine, $aLookupFields, $sDestField, 0);
		$sRes = $this->oLookupTable->Lookup($aLineData, $aLookupFields, $sDestField, 1, $bSkipIfEmpty);

		$this->assertEquals($sExpectedRes, $sRes);

		if ($sRes === \LookupTableExtended::LOOKUP_FIND) {
			$this->assertEquals($sExpectedValue, $aLineData[$iFieldIndex]);
		}
	}
}
