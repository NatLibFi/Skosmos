<?php

class VocabularyTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @var Model
     */
    private $model;
    private $jenamodel;

    protected function setUp(): void
    {
        $this->model = new Model();
        $this->jenamodel = new Model('../../tests/jenatestconfig.ttl');
    }

    /**
     * @covers Vocabulary::getId
     */
    public function testGetId()
    {
        $vocab = $this->model->getVocabulary('test');
        $id = $vocab->getId();
        $this->assertEquals('test', $id);
    }

    /**
     * @covers Vocabulary::getTitle
     */
    public function testGetTitle()
    {
        $vocab = $this->model->getVocabulary('test');
        $title = $vocab->getTitle();
        $this->assertEquals('Test ontology', $title);
    }

    /**
     * @covers Vocabulary::getEndpoint
     */
    public function testGetEndpoint()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $endpoint = $vocab->getEndpoint();
        $this->assertEquals(getenv('SKOSMOS_SPARQL_ENDPOINT'), $endpoint);
    }

    /**
     * @covers Vocabulary::getGraph
     */
    public function testGetGraph()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $graph = $vocab->getGraph();
        $this->assertEquals('http://www.skosmos.skos/testdiff/', $graph);
    }

    /**
     * @covers Vocabulary::getSparql
     */
    public function testGetSparql()
    {
        $vocab = $this->model->getVocabulary('test');
        $sparql = $vocab->getSparql();
        $this->assertInstanceOf('GenericSparql', $sparql);
    }

    /**
     * @covers Vocabulary::getSparql
     */
    public function testGetSparqlWithDialect()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $sparql = $vocab->getSparql();
        $this->assertInstanceOf('JenaTextSparql', $sparql);
    }

    /**
     * @covers Vocabulary::getUriSpace
     */
    public function testGetUriSpace()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $sparql = $vocab->getUriSpace();
        $this->assertEquals('http://www.skosmos.skos/onto/testdiff#', $sparql);
    }

    /**
     * @covers Vocabulary::getLocalName
     */
    public function testGetLocalName()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $name = $vocab->getLocalName('http://www.skosmos.skos/onto/testdiff#concept23');
        $this->assertEquals('concept23', $name);
    }

    /**
     * @covers Vocabulary::getConceptURI
     */
    public function testGetConceptURI()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $name = $vocab->getConceptURI('concept23');
        $this->assertEquals('http://www.skosmos.skos/onto/testdiff#concept23', $name);
    }

    /**
     * @covers Vocabulary::getConceptURI
     */
    public function testGetConceptURIWhenGivenAReadyURI()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $name = $vocab->getConceptURI('http://www.skosmos.skos/onto/testdiff#concept23');
        $this->assertEquals('http://www.skosmos.skos/onto/testdiff#concept23', $name);
    }

    /**
     * @covers Vocabulary::getDefaultConceptScheme
     */
    public function testGetDefaultConceptScheme()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $cs = $vocab->getDefaultConceptScheme();
        $this->assertEquals('http://www.skosmos.skos/testdiff#conceptscheme', $cs);
    }

    /**
     * @covers Vocabulary::getDefaultConceptScheme
     */
    public function testGetDefaultConceptSchemeNotSet()
    {
        $vocab = $this->model->getVocabulary('test');
        $cs = $vocab->getDefaultConceptScheme();
        $this->assertEquals('http://www.skosmos.skos/test/conceptscheme', $cs);
    }

    /**
     * @covers Vocabulary::getConceptSchemes
     */
    public function testGetConceptSchemesFromFuseki()
    {
        $vocab = $this->model->getVocabulary('test');
        $cs = $vocab->getConceptSchemes();
        foreach($cs as $scheme=>$label) {
            $this->assertEquals('http://www.skosmos.skos/test/conceptscheme', $scheme);
            $this->assertEquals('Test conceptscheme', $label['label']);
        }
    }

    /**
     * @covers Vocabulary::getLabelStatistics
     */
    public function testGetLabelStatistics()
    {
        $vocab = $this->model->getVocabulary('test');
        $stats = $vocab->getLabelStatistics();
        foreach($stats['terms'] as $lang=>$labels) {
            $this->assertEquals(11, $labels['skos:prefLabel']);
        }
    }

    /**
     * @covers Vocabulary::getStatistics
     */
    public function testGetStatistics()
    {
        $vocab = $this->model->getVocabulary('test');
        $stats = $vocab->getStatistics();
        $this->assertEquals(18, $stats['http://www.w3.org/2004/02/skos/core#Concept']['count']);
        $this->assertEquals(1, $stats['http://www.w3.org/2004/02/skos/core#Concept']['deprecatedCount']);
        $this->assertEquals(13, $stats['http://www.skosmos.skos/test-meta/TestClass']['count']);
        $this->assertEquals(1, $stats['http://www.skosmos.skos/test-meta/TestClass']['deprecatedCount']);
    }

    /**
     * @covers Vocabulary::listConceptGroups
     */
    public function testListConceptGroups()
    {
        $vocab = $this->model->getVocabulary('groups');
        $cgroups = $vocab->listConceptGroups('en');
        $expected = array(0 => array('uri' => 'http://www.skosmos.skos/groups/fish', 'hasMembers' => true, 'childGroups' => array('http://www.skosmos.skos/groups/sub'), 'prefLabel' => 'Fish'), 1 => array('uri' => 'http://www.skosmos.skos/groups/fresh', 'hasMembers' => true, 'prefLabel' => 'Freshwater fish'), 2 => array('uri' => 'http://www.skosmos.skos/groups/salt', 'hasMembers' => true, 'prefLabel' => 'Saltwater fish'),3 => array('uri' => 'http://www.skosmos.skos/groups/sub', 'hasMembers' => true, 'prefLabel' => 'Submarine-like fish'));
        $this->assertEquals($expected, $cgroups);
    }

    /**
     * @covers Vocabulary::listConceptGroupContents
     */
    public function testListConceptGroupContents()
    {
        $vocab = $this->model->getVocabulary('groups');
        $cgroups = $vocab->listConceptGroupContents('http://www.skosmos.skos/groups/salt', 'en');
        $expected = array(0 => array('uri' => 'http://www.skosmos.skos/groups/ta113','isSuper' => false,'hasMembers' => false,'type' => array(0 => 'skos:Concept'),'prefLabel' => 'Flatfish'));
        $this->assertEquals($expected, $cgroups);
    }

    /**
     * @covers Vocabulary::getAlphabet
     */
    public function testGetAlphabet()
    {
        $vocab = $this->model->getVocabulary('test');
        $alpha = $vocab->getAlphabet('en');
        $this->assertEquals(array("B","C","E","F","M","T","!*", "0-9"), $alpha);
    }

    /**
     * @covers Vocabulary::getAlphabet
     */
    public function testGetAlphabetIssue107()
    {
        $vocab = $this->model->getVocabulary('groups');
        $alpha = $vocab->getAlphabet('en');
        $this->assertEquals(array("G", "!*", "0-9"), $alpha);
    }

    /**
     * @covers Vocabulary::getInfo
     * @covers Vocabulary::parseVersionInfo
     */
    public function testGetInfo()
    {
        $vocab = $this->model->getVocabulary('test');
        $info = $vocab->getInfo();

        /* test different date variants since the details depend on locale data */
        $this->assertContains(
            $info['dc:modified'][0],
            array(
                'Wednesday 1 October 2014 at 16:29:03 Coordinated Universal Time',
                'Wednesday, 1 October 2014 at 16:29:03 Coordinated Universal Time',
            )
        );

        /* check the remaining data */
        unset($info['dc:modified']);
        $this->assertEquals(
            array(
                "dc:title" => array('Test ontology'),
                "rdf:type" => array(
                    'http://www.w3.org/2004/02/skos/core#ConceptScheme' =>
                        'http://www.w3.org/2004/02/skos/core#ConceptScheme'
                ),
                "owl:versionInfo" => array('The latest and greatest version'),
                "dc:description" => array('Description of Test ontology')
            ),
            $info
        );
    }

    /**
     * @covers Vocabulary::getInfo
     * @covers Vocabulary::parseVersionInfo
     */
    public function testGetInfoMultipleLabels()
    {
        $vocab = $this->model->getVocabulary('dates');
        $info = $vocab->getInfo();
        $this->assertEquals(array('Date information vocabulary'), $info['dc:title']);
    }

    /**
     * @covers Vocabulary::getInfo
     * @covers Vocabulary::parseVersionInfo
     */
    public function testGetInfoWithVersionInfo()
    {
        $vocab = $this->model->getVocabulary('dates');
        $info = $vocab->getInfo();
        $this->assertEquals(array('2016-02-11j14:05:26Z someone@skosmos.skos (r1197)'), $info['owl:versionInfo']);
    }

    /**
     * @covers Vocabulary::getInfo
     * @covers Vocabulary::parseVersionInfo
     */
    public function testGetInfoWithVersionInfoWithLanguage()
    {
        $vocab = $this->model->getVocabulary('test');
        $info = $vocab->getInfo('fi');
        $this->assertEqualsCanonicalizing([
            new EasyRdf\Literal('5', 'fi'),
            new EasyRdf\Literal('Version 5', 'fi'),
        ], $info['owl:versionInfo']);
    }

    /**
     * @covers Vocabulary::getInfo
     */
    public function testGetInfoWithDC11Label()
    {
        $vocab = $this->model->getVocabulary('testdiff');
        $info = $vocab->getInfo();
        $this->assertEquals(array("dc11:title" => array('Test ontology 2')), $info);
    }

    /**
     * @covers Vocabulary::getInfo
     * Test that vocabulary dates are displayed in the interface language
     */
    public function testGetInfoDateInInterfaceLanguage()
    {
        // Test with English interface
        $this->model->setLang('en');
        $vocab = $this->model->getVocabulary('test-hierarchy');
        $info = $vocab->getInfo();
        
        // The date should be formatted according to British English locale
        $this->assertArrayHasKey('dc:modified', $info);
        $modifiedDate = $info['dc:modified'][0];
        
        // Should contain English month/weekday names and time
        // 2014-10-01T16:29:03+02:00 converted to UTC is 2014-10-01T14:29:03+00:00
        $this->assertStringContainsString('2014', $modifiedDate);
        $this->assertStringContainsString('October', $modifiedDate);
        
        // Test with French interface
        $this->model->setLang('fr');
        $vocab_fr = $this->model->getVocabulary('test-hierarchy');
        $info_fr = $vocab_fr->getInfo();
        $modifiedDate_fr = $info_fr['dc:modified'][0];
        
        // Should contain French month/weekday names
        $this->assertStringContainsString('2014', $modifiedDate_fr);
        $this->assertStringContainsString('octobre', $modifiedDate_fr);
    }

    /**
     * @covers Vocabulary::getInfo
     * Test that vocabulary dates are converted to UTC timezone
     */
    public function testGetInfoDateTimezoneConversion()
    {
        $this->model->setLang('en');
        $vocab = $this->model->getVocabulary('test-hierarchy');
        $info = $vocab->getInfo();
        
        // Original date: 2014-10-01T16:29:03 (UTC+2)
        // Should be converted to: 2014-10-01T14:29:03 UTC
        $modifiedDate = $info['dc:modified'][0];
        $this->assertStringContainsString('14:29', $modifiedDate);
        $this->assertStringContainsString('Coordinated Universal Time', $modifiedDate);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     */
    public function testSearchConceptsAlphabetical()
    {
        $vocab = $this->model->getVocabulary('groups');
        $concepts = $vocab->searchConceptsAlphabetical('G', null, null, 'en');
        $this->assertCount(2, $concepts);
        $this->assertEquals('Grouped fish', $concepts[0]['prefLabel']);
        $this->assertEquals('Guppy', $concepts[1]['prefLabel']);
    }

    /**
    * @covers Vocabulary::searchConceptsAlphabetical
    */
    public function testSearchConceptsAlphabeticalExcludingDeprecated()
    {
        $vocab = $this->model->getVocabulary('groups');
        $concepts = $vocab->searchConceptsAlphabetical('T', null, null, 'en');
        $this->assertCount(0, $concepts);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     */
    public function testSearchConceptsAlphabeticalIncludingDeprecated()
    {
        $vocab = $this->model->getVocabulary('showDeprecated');
        $concepts = $vocab->searchConceptsAlphabetical('T', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertEquals('Tuna', $concepts[0]['prefLabel']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     * @covers GenericSparql::queryConceptsAlphabetical
     * @covers GenericSparql::generateAlphabeticalListQuery
     * @covers GenericSparql::transformAlphabeticalListResults
     */
    public function testSearchConceptsAlphabeticalQualifiedNotationGeneric()
    {
        $vocab = $this->model->getVocabulary('test-qualified-notation');

        $concepts = $vocab->searchConceptsAlphabetical('A', null, null, 'en');
        $this->assertCount(3, $concepts);
        $this->assertEquals('A', $concepts[0]['qualifier']);
        $this->assertEquals('qn1b', $concepts[1]['localname']);

        $concepts = $vocab->searchConceptsAlphabetical('B', null, null, 'en');
        $this->assertCount(4, $concepts);
        $this->assertEquals('C', $concepts[3]['qualifier']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     * @covers JenaTextSparql::queryConceptsAlphabetical
     * @covers JenaTextSparql::generateAlphabeticalListQuery
     * @covers GenericSparql::transformAlphabeticalListResults
     */
    public function testSearchConceptsAlphabeticalQualifiedNotation()
    {
        $vocab = $this->jenamodel->getVocabulary('test-qualified-notation');

        $concepts = $vocab->searchConceptsAlphabetical('A', null, null, 'en');
        $this->assertCount(3, $concepts);
        $this->assertEquals('A', $concepts[0]['qualifier']);
        $this->assertEquals('qn1b', $concepts[1]['localname']);

        $concepts = $vocab->searchConceptsAlphabetical('B', null, null, 'en');
        $this->assertCount(4, $concepts);
        $this->assertEquals('C', $concepts[3]['qualifier']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     * @covers GenericSparql::queryConceptsAlphabetical
     * @covers GenericSparql::generateAlphabeticalListQuery
     * @covers GenericSparql::transformAlphabeticalListResults
     */
    public function testSearchConceptsAlphabeticalQualifiedBroaderGeneric()
    {
        $vocab = $this->model->getVocabulary('test-qualified-broader');

        $concepts = $vocab->searchConceptsAlphabetical('A', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertArrayNotHasKey('qualifier', $concepts[0]);
        $this->assertEquals('qb1', $concepts[0]['localname']);

        $concepts = $vocab->searchConceptsAlphabetical('B', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertEquals('qb1', $concepts[0]['qualifier']);

        $concepts = $vocab->searchConceptsAlphabetical('C', null, null, 'en');
        $this->assertCount(2, $concepts);
        $this->assertEquals('qb1', $concepts[0]['qualifier']);
        $this->assertEquals('qb2', $concepts[1]['qualifier']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     * @covers JenaTextSparql::queryConceptsAlphabetical
     * @covers JenaTextSparql::generateAlphabeticalListQuery
     * @covers GenericSparql::transformAlphabeticalListResults
     */
    public function testSearchConceptsAlphabeticalQualifiedBroader()
    {
        $vocab = $this->jenamodel->getVocabulary('test-qualified-broader');

        $concepts = $vocab->searchConceptsAlphabetical('A', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertArrayNotHasKey('qualifier', $concepts[0]);
        $this->assertEquals('qb1', $concepts[0]['localname']);

        $concepts = $vocab->searchConceptsAlphabetical('B', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertEquals('qb1', $concepts[0]['qualifier']);

        $concepts = $vocab->searchConceptsAlphabetical('C', null, null, 'en');
        $this->assertCount(2, $concepts);
        $this->assertEquals('qb1', $concepts[0]['qualifier']);
        $this->assertEquals('qb2', $concepts[1]['qualifier']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     */
    public function testSearchConceptsAlphabeticalDigits()
    {
        $vocab = $this->model->getVocabulary('groups');
        $concepts = $vocab->searchConceptsAlphabetical('0-9', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertEquals('3-eyed fish', $concepts[0]['prefLabel']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     */
    public function testSearchConceptsAlphabeticalSpecial()
    {
        $vocab = $this->model->getVocabulary('groups');
        $concepts = $vocab->searchConceptsAlphabetical('!*', null, null, 'en');
        $this->assertCount(1, $concepts);
        $this->assertEquals("'fish and chips'", $concepts[0]['prefLabel']);
    }

    /**
     * @covers Vocabulary::searchConceptsAlphabetical
     */
    public function testSearchConceptsAlphabeticalEverything()
    {
        $vocab = $this->model->getVocabulary('groups');
        $concepts = $vocab->searchConceptsAlphabetical('*', null, null, 'en');
        $this->assertCount(4, $concepts);
    }

    /**
     * @covers Vocabulary::getBreadCrumbs
     * @covers Vocabulary::combineCrumbs
     * @covers Vocabulary::getCrumbs
     */
    public function testGetBreadCrumbs()
    {
        $resource = $this->getMockBuilder('EasyRdf\Resource')->disableOriginalConstructor()->getMock();
        $vocabstub = $this->getMockBuilder('Vocabulary')->onlyMethods(array('getConceptTransitiveBroaders'))->setConstructorArgs(array($this->model, $resource))->getMock();
        $vocabstub->method('getConceptTransitiveBroaders')->willReturn(array( 'http://www.yso.fi/onto/yso/p4762' => array( 'label' => 'objects', ), 'http://www.yso.fi/onto/yso/p1674' => array( 'label' => 'physical whole', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p4762', ), ), 'http://www.yso.fi/onto/yso/p14606' => array( 'label' => 'layers', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p1674', ), ), ));
        $result = $vocabstub->getBreadCrumbs('en', 'http://www.yso.fi/onto/yso/p14606');
        foreach($result['breadcrumbs'][0] as $crumb) {
            $this->assertInstanceOf('Breadcrumb', $crumb);
        }
    }

    /**
     * @covers Vocabulary::getBreadCrumbs
     * @covers Vocabulary::combineCrumbs
     * @covers Vocabulary::getCrumbs
     */
    public function testGetBreadCrumbsShortening()
    {
        $resource = $this->getMockBuilder('EasyRdf\Resource')->disableOriginalConstructor()->getMock();
        $vocabstub = $this->getMockBuilder('Vocabulary')->onlyMethods(array('getConceptTransitiveBroaders'))->setConstructorArgs(array($this->model, $resource))->getMock();
        $vocabstub->method('getConceptTransitiveBroaders')->willReturn(array( 'http://www.yso.fi/onto/yso/p4762' => array( 'label' => 'objects', ), 'http://www.yso.fi/onto/yso/p13871' => array( 'label' => 'thai language', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p10834', ), ), 'http://www.yso.fi/onto/yso/p556' => array( 'label' => 'languages', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p2881', ), ), 'http://www.yso.fi/onto/yso/p8965' => array( 'label' => 'Sino-Tibetan languages', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p556', ), ), 'http://www.yso.fi/onto/yso/p3358' => array( 'label' => 'systems', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p4762', ), ), 'http://www.yso.fi/onto/yso/p10834' => array( 'label' => 'Tai languages', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p8965', ), ), 'http://www.yso.fi/onto/yso/p2881' => array( 'label' => 'cultural systems', 'direct' => array( 0 => 'http://www.yso.fi/onto/yso/p3358', ), ), ));
        $result = $vocabstub->getBreadCrumbs('en', 'http://www.yso.fi/onto/yso/p13871');
        $this->assertEquals(6, sizeof($result['breadcrumbs'][0]));
    }

    /**
     * @covers Vocabulary::getBreadCrumbs
     * @covers Vocabulary::combineCrumbs
     * @covers Vocabulary::getCrumbs
     */
    public function testGetBreadCrumbsCycle()
    {
        $vocab = $this->model->getVocabulary('cycle');
        $result = $vocab->getBreadCrumbs('en', 'http://www.skosmos.skos/cycle/ta4');
        foreach ($result['breadcrumbs'][0] as $crumb) {
            $this->assertInstanceOf('Breadcrumb', $crumb);
        }
    }

    /**
     * @covers Vocabulary::getTopConcepts
     */
    public function testGetTopConcepts()
    {
        $vocab = $this->model->getVocabulary('test');
        $prop = $vocab->getTopConcepts();
        $this->assertEquals(array(0 => array('uri' => 'http://www.skosmos.skos/test/ta1','label' => 'Fish','hasChildren' => true, 'topConceptOf' => 'http://www.skosmos.skos/test/conceptscheme')), $prop);
    }

    /**
     * @covers Vocabulary::getChangeList
     */
    public function testGetChangeList()
    {
        $vocab = $this->model->getVocabulary('changes');
        $changeList = $vocab->getChangeList('dc:created', 'en', 0, 5);
        $expected = array('uri' => 'http://www.skosmos.skos/changes/d3', 'prefLabel' => 'Hurr Durr', 'date' => DateTime::__set_state(array('date' => '2010-02-12 10:26:39.000000', 'timezone_type' => 3, 'timezone' => 'UTC')), 'deprecated' => false);
        $this->assertEquals($expected, $changeList[2]);
    }

    /**
     * @covers Vocabulary::getChangeList
     */
    public function testGetChangeListWithCutoff()
    {
        // the changesCutoff vocabulary overrides the global cutoff (0 = disabled)
        // with a 30 day window, so only the future-dated concepts should be included,
        // regardless of whether their dates are xsd:date or xsd:dateTime literals
        $vocab = $this->model->getVocabulary('changesCutoff');
        $changeList = $vocab->getChangeList('dc:created', 'en', 0, 10);
        $uris = array();
        foreach ($changeList as $concept) {
            $uris[] = $concept['uri'];
        }
        $this->assertEquals(
            array('http://www.skosmos.skos/changesCutoff/c1', 'http://www.skosmos.skos/changesCutoff/c3'),
            $uris
        );
    }

    /**
     * @covers Vocabulary::verifyVocabularyLanguage
     */
    public function testVerifyVocabularyLanguage()
    {
        $vocab = $this->model->getVocabulary('test');
        $this->assertEquals('en', $vocab->verifyVocabularyLanguage('en'));
        $this->assertEquals('en', $vocab->verifyVocabularyLanguage('de'));
    }

    /**
     * @covers Vocabulary::getShortName
     */
    public function testGetShortName()
    {
        $vocab = $this->model->getVocabulary('test');
        $this->assertEquals('Test short', $vocab->getShortName());
    }

    /**
     * @covers Vocabulary::getShortName
     */
    public function testGetShortNameLang()
    {
        $this->model->setLang('fi');
        $vocab = $this->model->getVocabulary('test');
        $this->assertEquals('Testi lyhyt', $vocab->getShortName());
    }

    /**
     * @covers Vocabulary::getConceptLabel
     */
    public function testGetConceptLabel()
    {
        $vocab = $this->model->getVocabulary('test');
        $lits = $vocab->getConceptLabel('http://www.skosmos.skos/test/ta112', 'en');
        $this->assertEquals('Carp', $lits['en']->getValue());
    }

    /**
     * @covers Vocabulary::getConfig
     */
    public function testGetConfig()
    {
        $vocab = $this->model->getVocabulary('test');
        $this->assertInstanceOf('VocabularyConfig', $vocab->getConfig());
    }

    /**
     * @covers Vocabulary::listConceptGroups
     */
    public function testListConceptGroupsNoGroupsDefined()
    {
        $mockres = $this->getMockBuilder('EasyRdf\Resource')->disableOriginalConstructor()->getMock();
        $mockres->method('getLiteral')->will($this->returnValue(null));
        $vocab = new Vocabulary($this->model, $mockres);
        $this->assertEquals(array(), $vocab->listConceptGroups());
    }

    /**
     * @covers Vocabulary::listConceptGroupContents
     */
    public function testListConceptGroupContentsNoGroupFound()
    {
        $mockres = $this->getMockBuilder('EasyRdf\Resource')->disableOriginalConstructor()->getMock();
        $mockres->method('getLiteral')->will($this->returnValue(null));
        $vocab = new Vocabulary($this->model, $mockres);
        $this->assertEquals(array(), $vocab->listConceptGroups());
    }

    /**
     * @covers Vocabulary::getConceptNarrowers
     */
    public function testGetConceptNarrowers()
    {
        $vocab = $this->model->getVocabulary('test');
        $narrowers = $vocab->getConceptNarrowers('http://www.skosmos.skos/test/ta112', 'en');
        $this->assertEquals(array('http://www.skosmos.skos/test/ta121' => array('label' => 'Crucian carp')), $narrowers);
        $this->assertEquals(1, sizeof($narrowers));
    }

    /**
     * @covers Vocabulary::getConceptBroaders
     */
    public function testGetConceptBroaders()
    {
        $vocab = $this->model->getVocabulary('test');
        $broaders = $vocab->getConceptBroaders('http://www.skosmos.skos/test/ta112', 'en');
        $this->assertEquals(array('http://www.skosmos.skos/test/ta1' => array('label' => 'Fish')), $broaders);
        $this->assertEquals(1, sizeof($broaders));
    }

    /**
     * @covers Vocabulary::getConceptInfo
     */
    public function testGetConceptInfo()
    {
        $vocab = $this->model->getVocabulary('test');
        $concept = $vocab->getConceptInfo('http://www.skosmos.skos/test/ta112', 'en');
        $this->assertInstanceOf('Concept', $concept);
    }

    /**
     * @covers Vocabulary::getConceptScheme
     */
    public function testGetConceptScheme()
    {
        $vocab = $this->model->getVocabulary('http304');
        $conceptSchemeUri = $vocab->getDefaultConceptScheme();
        $conceptScheme = $vocab->getConceptScheme($conceptSchemeUri);
        $this->assertEquals(
            "Test Main Concept Scheme",
            $conceptScheme->getLiteral($conceptSchemeUri, "skos:prefLabel")
        );
    }

    /**
     * @covers Vocabulary::getModifiedDate
     */
    public function testGetModifiedDate()
    {
        $vocab = $this->model->getVocabulary('http304');
        $this->assertEquals(
            new DateTime("2018-12-13T06:28:14+00:00"),
            $vocab->getModifiedDate()
        );
    }

    /**
     * @covers Vocabulary::getModifiedDate without date
     */
    public function testGetModifiedDateNoConceptScheme()
    {
        $vocab = $this->model->getVocabulary('dates');
        $this->assertNull(
            $vocab->getModifiedDate()
        );
    }

    /**
     * @covers Vocabulary::getModifiedDate
     */
    public function testGetModifiedDateConceptScheme()
    {
        $vocab = $this->model->getVocabulary('test-hierarchy');
        $modifiedDate = $vocab->getModifiedDate();
        // The dates vocabulary now has a ConceptScheme with a modified date
        $this->assertInstanceOf(DateTime::class, $modifiedDate);
        // Returns the date in the original timezone (+00:00)
        // 2014-10-01T16:29:03+02:00
        $this->assertEquals('2014-10-01 16:29:03', $modifiedDate->format('Y-m-d H:i:s'));
        $this->assertEquals('+02:00', $modifiedDate->format('P'));
    }

    /**
     * @covers Vocabulary::getModifiedDate
     */
    public function testGetModifiedDateNoTimestampOnConceptScheme()
    {
        $vocab = $this->model->getVocabulary('groups');
        $this->assertNull(
            $vocab->getModifiedDate()
        );
    }
}
