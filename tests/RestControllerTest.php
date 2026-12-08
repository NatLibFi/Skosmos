<?php

class RestControllerTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @var Model
     */
    private $model;
    /**
     * @var RestController
     */
    private $controller;
    protected function setUp(): void
    {
        $this->model = Mockery::mock(new Model());
        $this->controller = new RestController($this->model);
    }

    protected function tearDown(): void
    {
        ob_clean();
    }

    /**
     * @covers RestController::data
     */
    public function testDataAsJson()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta117');
        $request->setVocab("test");
        $this->controller->data($request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "isothes":"http://purl.org/iso25964/skos-thes#",
      "rdfs":"http://www.w3.org/2000/01/rdf-schema#",
      "owl":"http://www.w3.org/2002/07/owl#",
      "dct":"http://purl.org/dc/terms/",
      "dc11":"http://purl.org/dc/elements/1.1/",
      "uri":"@id",
      "type":"@type",
      "lang":"@language",
      "value":"@value",
      "graph":"@graph",
      "label":"rdfs:label",
      "prefLabel":"skos:prefLabel",
      "altLabel":"skos:altLabel",
      "hiddenLabel":"skos:hiddenLabel",
      "broader":"skos:broader",
      "narrower":"skos:narrower",
      "related":"skos:related",
      "inScheme":"skos:inScheme",
      "exactMatch":"skos:exactMatch",
      "closeMatch":"skos:closeMatch",
      "broadMatch":"skos:broadMatch",
      "narrowMatch":"skos:narrowMatch",
      "relatedMatch":"skos:relatedMatch"
   },
   "graph":[
      {
         "uri":"http://www.skosmos.skos/test-meta/TestClass",
         "type":"owl:Class",
         "label":{
            "lang":"en",
            "value":"Test class"
         }
      },
      {
         "uri":"http://www.skosmos.skos/test/conceptscheme",
         "type":"skos:ConceptScheme",
         "label":{
            "lang":"en",
            "value":"Test conceptscheme"
         }
      },
      {
         "uri":"http://www.skosmos.skos/test/ta1",
         "type":[
            "http://www.skosmos.skos/test-meta/TestClass",
            "skos:Concept"
         ],
         "narrower":{
            "uri":"http://www.skosmos.skos/test/ta117"
         },
         "prefLabel":{
            "lang":"en",
            "value":"Fish"
         }
      },
      {
         "uri":"http://www.skosmos.skos/test/ta115",
         "type":[
            "http://www.skosmos.skos/test-meta/TestClass",
            "skos:Concept"
         ],
         "prefLabel":{
            "lang":"en",
            "value":"Eel"
         }
      },
      {
         "uri":"http://www.skosmos.skos/test/ta117",
         "type":[
            "http://www.skosmos.skos/test-meta/TestClass",
            "skos:Concept"
         ],
         "broader":{
            "uri":"http://www.skosmos.skos/test/ta1"
         },
         "inScheme":{
            "uri":"http://www.skosmos.skos/test/conceptscheme"
         },
         "prefLabel":{
            "lang":"en",
            "value":"3D Bass"
         },
         "relatedMatch":{
            "uri":"http://www.skosmos.skos/test/ta115"
         }
      },
      {
         "uri":"skos:broader",
         "label":{
            "lang":"en",
            "value":"has broader"
         }
      },
      {
         "uri":"skos:prefLabel",
         "label":{
            "lang":"en",
            "value":"preferred label"
         }
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchJsonLd()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', '*bass');
        $this->controller->search($request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "isothes":"http://purl.org/iso25964/skos-thes#",
      "onki":"http://schema.onki.fi/onki#",
      "uri":"@id",
      "type":"@type",
      "results":{
         "@id":"onki:results",
         "@container":"@list"
      },
      "prefLabel":"skos:prefLabel",
      "altLabel":"skos:altLabel",
      "hiddenLabel":"skos:hiddenLabel"
   },
   "uri":"",
   "results":[
      {
         "uri":"http://www.skosmos.skos/test/ta117",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "prefLabel":"3D Bass",
         "lang":"en",
         "vocab":"test"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta116",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "prefLabel":"Bass",
         "lang":"en",
         "vocab":"test"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "prefLabel":"Black sea bass",
         "lang":"en",
         "vocab":"test"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchJsonLdWithAdditionalFields()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', '*bass');
        $request->setQueryParam('fields', 'broader relatedMatch');
        $this->controller->search($request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "isothes":"http://purl.org/iso25964/skos-thes#",
      "onki":"http://schema.onki.fi/onki#",
      "uri":"@id",
      "type":"@type",
      "results":{
         "@id":"onki:results",
         "@container":"@list"
      },
      "prefLabel":"skos:prefLabel",
      "altLabel":"skos:altLabel",
      "hiddenLabel":"skos:hiddenLabel",
      "broader":"skos:broader",
      "relatedMatch":"skos:relatedMatch"
   },
   "uri":"",
   "results":[
      {
         "uri":"http://www.skosmos.skos/test/ta117",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "broader":[
            {
               "uri":"http://www.skosmos.skos/test/ta1"
            }
         ],
         "relatedMatch":[
            {
               "uri":"http://www.skosmos.skos/test/ta115"
            }
         ],
         "prefLabel":"3D Bass",
         "lang":"en",
         "vocab":"test"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta116",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "broader":[
            {
               "uri":"http://www.skosmos.skos/test/ta1"
            }
         ],
         "prefLabel":"Bass",
         "lang":"en",
         "vocab":"test"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "type":[
            "skos:Concept",
            "http://www.skosmos.skos/test-meta/TestClass"
         ],
         "broader":[
            {
               "uri":"http://www.skosmos.skos/test/ta116"
            }
         ],
         "prefLabel":"Black sea bass",
         "lang":"en",
         "vocab":"test"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchWithoutUniqueParam()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', 'assyr*');
        $request->setQueryParam('vocab', 'yso');
        $request->setQueryParam('unique', 'false');
        $this->controller->search($request);

        $out = json_decode(ob_get_clean());
        $this->assertCount(13, $out->results);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchWithUniqueParam()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', 'assyr*');
        $request->setQueryParam('vocab', 'yso');
        $request->setQueryParam('unique', 'true');
        $this->controller->search($request);

        $out = json_decode(ob_get_clean());
        $this->assertCount(8, $out->results);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchWithDistinguisherLabelsWithoutUniqueParam()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', '*label');
        $request->setQueryParam('vocab', 'dup');
        $this->controller->search($request);

        $out = json_decode(ob_get_clean());
        $this->assertCount(6, $out->results);

        $resultsByUri = array_column($out->results, null, 'uri');
        $expectedLabel = "Authored term";
        $actualLabel = $resultsByUri['http://www.skosmos.skos/dup/d2']->distinguisherLabels[0];
        $this->assertEquals($expectedLabel, $actualLabel);
    }

    /**
     * @covers RestController::search
     */
    public function testSearchWithDistinguisherLabelsWithUniqueParam()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', '*label');
        $request->setQueryParam('vocab', 'dup');
        $request->setQueryParam('unique', 'true');
        $this->controller->search($request);

        $out = json_decode(ob_get_clean());
        $this->assertCount(5, $out->results);

        $resultsByUri = array_column($out->results, null, 'uri');
        $expectedLabel = "Broad label";
        $actualLabel = $resultsByUri['http://www.skosmos.skos/dup/d1']->distinguisherLabels[0];
        $this->assertEquals($expectedLabel, $actualLabel);
    }
    /**
     * Data provider for testSearchWithZero test.
     */
    public static function provideSearchWithZeroData(): array
    {
        return [
          ['0', true],
          ['1', true],
          ['-1', true],
          ['skosmos', true],
          ['', false],
          [' ', false]
        ];
    }

    /**
     * @covers RestController::search
     * @dataProvider provideSearchWithZeroData
     * @param $query string the search query
     * @param $isSuccess bool whether the request must succeed or fail
     */
    public function testSearchWithZero(string $query, bool $isSuccess)
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setQueryParam('query', $query);
        $request->setQueryParam('fields', 'broader relatedMatch');
        $this->controller->search($request);

        $out = ob_get_clean();

        if ($isSuccess) {
            $this->assertStringNotContainsString("400 Bad Request", $out, "The REST search call returned an unexpected 400 bad request error!");
        } else {
            $this->assertStringContainsString("400 Bad Request", $out, "The REST search call DID NOT return an expected 400 bad request error!");
        }
    }

    /**
     * @covers RestController::indexLetters
     */
    public function testIndexLettersJsonLd()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setVocab('test');
        $request->setLang('en');
        $this->controller->indexLetters($request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "uri":"@id",
      "type":"@type",
      "indexLetters":{
         "@id":"skosmos:indexLetters",
         "@container":"@list",
         "@language":"en"
      }
   },
   "uri":"",
   "indexLetters":[
      "B",
      "C",
      "E",
      "F",
      "M",
      "T",
      "!*",
      "0-9"
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::indexConcepts
     */
    public function testIndexConceptsJsonLd()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setVocab('test');
        $request->setLang('en');
        $this->controller->indexConcepts("B", $request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "uri":"@id",
      "type":"@type",
      "indexConcepts":{
         "@id":"skosmos:indexConcepts",
         "@container":"@list"
      }
   },
   "uri":"",
   "indexConcepts":[
      {
         "uri":"http://www.skosmos.skos/test/ta116",
         "localname":"ta116",
         "prefLabel":"Bass",
         "lang":"en"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "localname":"ta122",
         "prefLabel":"Black sea bass",
         "lang":"en"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta114",
         "localname":"ta114",
         "prefLabel":"Buri",
         "lang":"en"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::indexConcepts
     */
    public function testIndexConceptsJsonLdLimit()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setVocab('test');
        $request->setLang('en');
        $request->setQueryParam('limit', '2');
        $this->controller->indexConcepts("B", $request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "uri":"@id",
      "type":"@type",
      "indexConcepts":{
         "@id":"skosmos:indexConcepts",
         "@container":"@list"
      }
   },
   "uri":"",
   "indexConcepts":[
      {
         "uri":"http://www.skosmos.skos/test/ta116",
         "localname":"ta116",
         "prefLabel":"Bass",
         "lang":"en"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "localname":"ta122",
         "prefLabel":"Black sea bass",
         "lang":"en"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::indexConcepts
     */
    public function testIndexConceptsJsonLdOffset()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setVocab('test');
        $request->setLang('en');
        $request->setQueryParam('offset', '1');
        $this->controller->indexConcepts("B", $request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "uri":"@id",
      "type":"@type",
      "indexConcepts":{
         "@id":"skosmos:indexConcepts",
         "@container":"@list"
      }
   },
   "uri":"",
   "indexConcepts":[
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "localname":"ta122",
         "prefLabel":"Black sea bass",
         "lang":"en"
      },
      {
         "uri":"http://www.skosmos.skos/test/ta114",
         "localname":"ta114",
         "prefLabel":"Buri",
         "lang":"en"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::indexConcepts
     */
    public function testIndexConceptsJsonLdLimitOffset()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setVocab('test');
        $request->setLang('en');
        $request->setQueryParam('limit', '1');
        $request->setQueryParam('offset', '1');
        $this->controller->indexConcepts("B", $request);

        $out = ob_get_clean();

        $expected = <<<EOD
{
   "@context":{
      "skos":"http://www.w3.org/2004/02/skos/core#",
      "uri":"@id",
      "type":"@type",
      "indexConcepts":{
         "@id":"skosmos:indexConcepts",
         "@container":"@list"
      }
   },
   "uri":"",
   "indexConcepts":[
      {
         "uri":"http://www.skosmos.skos/test/ta122",
         "localname":"ta122",
         "prefLabel":"Black sea bass",
         "lang":"en"
      }
   ]
}
EOD;

        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

     /**
     * @covers RestController::label
     */
    public function testLabelOnePrefOneAltLabel()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta112');
        $request->setVocab('test');
        $request->setLang('en');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "prefLabel": "skos:prefLabel",
         "altLabel": "skos:altLabel",
        "hiddenLabel": "skos:hiddenLabel",
        "@language": "en"
     },
    "uri": "http://www.skosmos.skos/test/ta112",
    "prefLabel": "Carp",
    "altLabel": [
        "Golden crucian"
     ]
 }
EOD;
        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

     /**
     * @covers RestController::label
     */
    public function testLabelGlobal()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta112');
        $request->setLang('en');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "prefLabel": "skos:prefLabel",
         "altLabel": "skos:altLabel",
        "hiddenLabel": "skos:hiddenLabel",
        "@language": "en"
     },
    "uri": "http://www.skosmos.skos/test/ta112",
    "prefLabel": "Carp",
    "altLabel": [
        "Golden crucian"
     ]
 }
EOD;
        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

     /**
     * @covers RestController::label
     */
    public function testLabelGlobalNonexistentVocab()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/nonexistent/vocab');
        $request->setLang('en');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = "404 Not Found : Could not find concept <http://www.skosmos.skos/nonexistent/vocab>";
        $this->assertEquals($expected, $out);
    }

    /**
     * @covers RestController::label
     */
    public function testLabelOnePrefOneHiddenLabel()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta112');
        $request->setVocab('test');
        $request->setLang('fi');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "prefLabel": "skos:prefLabel",
         "altLabel": "skos:altLabel",
        "hiddenLabel": "skos:hiddenLabel",
        "@language": "fi"
     },
    "uri": "http://www.skosmos.skos/test/ta112",
    "prefLabel": "Karppi",
    "hiddenLabel": [
        "Karpit"
     ]
 }
EOD;
        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::label
     */
    public function testLabelOnePrefLabel()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta111');
        $request->setVocab('test');
        $request->setLang('en');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "prefLabel": "skos:prefLabel",
         "altLabel": "skos:altLabel",
        "hiddenLabel": "skos:hiddenLabel",
        "@language": "en"
     },
    "uri": "http://www.skosmos.skos/test/ta111",
    "prefLabel": "Tuna"
 }
EOD;
        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::label
     */
    public function testLabelNoPrefLabel()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/ta111');
        $request->setVocab('test');
        $request->setLang('sv');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "prefLabel": "skos:prefLabel",
         "altLabel": "skos:altLabel",
        "hiddenLabel": "skos:hiddenLabel",
        "@language": "sv"
     },
    "uri": "http://www.skosmos.skos/test/ta111"
 }
EOD;
        $this->assertJsonStringEqualsJsonString($expected, $out);
    }

    /**
     * @covers RestController::label
     */
    public function testLabelNoConcept()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test/nonexistent');
        $request->setVocab('test');
        $request->setLang('en');

        $this->controller->label($request);
        $out = ob_get_clean();

        $expected = "404 Not Found : Could not find concept <http://www.skosmos.skos/test/nonexistent>";
        $this->assertEquals($expected, $out);
    }

    /**
     * @covers RestController::newConcepts
     */
    public function testNewConcepts()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/changes');
        $request->setVocab('changes');
        $request->setLang('en');
        $request->setContentLang('en');
        $request->setQueryParam('offset', '0');

        $this->controller->newConcepts($request);
        $changeList = ob_get_clean();

        $expected = <<<EOD
 {"@context": {
         "skos": "http://www.w3.org/2004/02/skos/core#",
         "uri": "@id",
         "type": "@type",
         "@language": "en",
         "prefLabel": "skos:prefLabel",
         "xsd": "http://www.w3.org/2001/XMLSchema#",
         "date": { "@id":"http://purl.org/dc/terms/date","@type":"http://www.w3.org/2001/XMLSchema#dateTime" },
         "deprecated": { "@id":"http://www.w3.org/2002/07/owl#deprecated","@type":"http://www.w3.org/2001/XMLSchema#boolean" }
     },
    "changeList": [
              { 
                  "uri": "http://www.skosmos.skos/changes/d5",
                  "prefLabel": "No replacement",
                  "date": "2021-02-04T12:46:33+0000",
                  "deprecated": true
              },
              {
                  "uri": "http://www.skosmos.skos/changes/d4",
                  "prefLabel": "Fourth date",
                  "date": "2021-01-03T12:46:33+0000",
                  "replacedBy": "http://www.skosmos.skos/changes/d3",
                  "replacingLabel": "Hurr Durr",
                  "deprecated": true
              },
              {
                  "uri": "http://www.skosmos.skos/changes/d3",
                  "prefLabel": "Hurr Durr",
                  "date": "2010-02-12T10:26:39+0000",
                  "deprecated": false
              },
              {
                  "uri": "http://www.skosmos.skos/changes/d2",
                  "prefLabel": "Second date",
                  "date": "2010-02-12T15:26:39+0000",
                  "deprecated": false
              },
              {
                  "uri": "http://www.skosmos.skos/changes/d1",
                  "prefLabel": "A date",
                  "date": "2000-01-03T12:46:39+0000",
                  "deprecated": false
              } 
      ]
 }
EOD;
        $this->assertJsonStringEqualsJsonString($changeList, $expected);

    }

      /**
     * @covers RestController::modifiedConcepts
     */
    public function testModifiedConcepts()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/test');
        $request->setVocab('test');
        $request->setLang('en');
        $request->setContentLang('en');
        $request->setQueryParam('offset', '0');

        $this->controller->modifiedConcepts($request);
        $changeList = ob_get_clean();

        $expected = <<<EOD
{"@context": {
        "skos": "http://www.w3.org/2004/02/skos/core#",
        "uri": "@id",
        "type": "@type",
        "@language": "en",
        "prefLabel": "skos:prefLabel",
        "xsd": "http://www.w3.org/2001/XMLSchema#",
        "date": { "@id":"http://purl.org/dc/terms/date","@type":"http://www.w3.org/2001/XMLSchema#dateTime" },
        "deprecated": { "@id":"http://www.w3.org/2002/07/owl#deprecated","@type":"http://www.w3.org/2001/XMLSchema#boolean" }
    },
   "changeList": [ { "uri":"http://www.skosmos.skos/test/ta123", "prefLabel":"multiple broaders", "date":"2014-10-01T16:29:03+0000", "deprecated":false } ]
}
EOD;
        $this->assertJsonStringEqualsJsonString($changeList, $expected);

    }

 /**
     * @covers RestController::modifiedConcepts
     * @covers RestController::changedConcepts
     */
    public function testDeprecatedChanges()
    {
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setURI('http://www.skosmos.skos/changes');
        $request->setVocab('changes');
        $request->setLang('en');
        $request->setContentLang('en');
        $request->setQueryParam('offset', '0');

        $this->controller->modifiedConcepts($request);
        $changeList = ob_get_clean();

        $expected = <<<EOD
{"@context": {
        "skos": "http://www.w3.org/2004/02/skos/core#",
        "uri": "@id",
        "type": "@type",
        "@language": "en",
        "prefLabel": "skos:prefLabel",
        "xsd": "http://www.w3.org/2001/XMLSchema#",
        "date": { "@id":"http://purl.org/dc/terms/date","@type":"http://www.w3.org/2001/XMLSchema#dateTime" },
        "deprecated": { "@id":"http://www.w3.org/2002/07/owl#deprecated","@type":"http://www.w3.org/2001/XMLSchema#boolean" }
    },
    "changeList": [
      { "date": "2021-02-04T12:46:33+0000", "deprecated": true, "prefLabel": "No replacement", "uri": "http://www.skosmos.skos/changes/d5" },
      { "date": "2021-01-03T12:46:30+0000", "deprecated": false, "prefLabel": "A date", "uri": "http://www.skosmos.skos/changes/d1" },
      { "date": "2021-01-03T12:46:33+0000", "deprecated": true, "prefLabel": "Fourth date", "replacedBy": "http://www.skosmos.skos/changes/d3", "replacingLabel": "Hurr Durr", "uri": "http://www.skosmos.skos/changes/d4" },
      { "date": "2021-01-03T12:46:32+0000", "deprecated": false, "prefLabel": "Hurr Durr", "uri": "http://www.skosmos.skos/changes/d3" },
      { "date": "2021-01-03T12:46:31+0000", "deprecated": false, "prefLabel": "Second date", "uri": "http://www.skosmos.skos/changes/d2" }
    ]
}
EOD;
        $this->assertJsonStringEqualsJsonString($changeList, $expected);
    }

    /**
     * @covers RestController::vocabularyStatistics
     */
    public function testVocabularyStatistics()
    {
        $skosmosBaseHref = getenv('SKOSMOS_BASE_HREF');
        ob_start();

        $request = new Request($this->model);
        $request->setQueryParam('format', 'application/json');
        $request->setVocab('test');
        $request->setLang('en');

        $this->controller->vocabularyStatistics($request);
        $statistics = ob_get_clean();

        $expected = <<<EOD
{
  "@context": {
    "rdfs": "http://www.w3.org/2000/01/rdf-schema#",
    "skos": "http://www.w3.org/2004/02/skos/core#",
    "void": "http://rdfs.org/ns/void#",
    "onki": "http://schema.onki.fi/onki#",
    "uri": "@id",
    "id": "onki:vocabularyIdentifier",
    "concepts": "void:classPartition",
    "label": "rdfs:label",
    "class": {
      "@id": "void:class",
      "@type": "@id"
    },
    "subTypes": {
      "@id": "void:class",
      "@type": "@id"
    },
    "count": "void:entities",
    "@language": "en",
    "@base": "{$skosmosBaseHref}rest/v1/test/"
  },
  "uri": "",
  "id": "test",
  "title": "Test ontology",
  "concepts": {
    "class": "http://www.w3.org/2004/02/skos/core#Concept",
    "label": "Concept",
    "count": 18,
    "deprecatedCount": 1
  },
  "subTypes": [
    {
      "type": "http://www.skosmos.skos/test-meta/TestClass",
      "count": 13,
      "deprecatedCount": 1,
      "label": "Test class"
    }
  ]
}
EOD;
        $this->assertJsonStringEqualsJsonString($statistics, $expected);
    }
}
