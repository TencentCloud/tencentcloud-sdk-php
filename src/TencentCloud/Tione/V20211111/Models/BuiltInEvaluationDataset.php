<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 内置的评测数据集
 *
 * @method string getId() 获取内置评测集 ID
 * @method void setId(string $Id) 设置内置评测集 ID
 * @method string getName() 获取内置评测集名称
 * @method void setName(string $Name) 设置内置评测集名称
 * @method string getDescription() 获取内置评测集简介
 * @method void setDescription(string $Description) 设置内置评测集简介
 * @method array getSamples() 获取内置评测集样例
 * @method void setSamples(array $Samples) 设置内置评测集样例
 * @method array getMetricIntros() 获取评测指标简介
 * @method void setMetricIntros(array $MetricIntros) 设置评测指标简介
 */
class BuiltInEvaluationDataset extends AbstractModel
{
    /**
     * @var string 内置评测集 ID
     */
    public $Id;

    /**
     * @var string 内置评测集名称
     */
    public $Name;

    /**
     * @var string 内置评测集简介
     */
    public $Description;

    /**
     * @var array 内置评测集样例
     */
    public $Samples;

    /**
     * @var array 评测指标简介
     */
    public $MetricIntros;

    /**
     * @param string $Id 内置评测集 ID
     * @param string $Name 内置评测集名称
     * @param string $Description 内置评测集简介
     * @param array $Samples 内置评测集样例
     * @param array $MetricIntros 评测指标简介
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Samples",$param) and $param["Samples"] !== null) {
            $this->Samples = [];
            foreach ($param["Samples"] as $key => $value){
                $obj = new BuiltInEvaluationDatasetItem();
                $obj->deserialize($value);
                array_push($this->Samples, $obj);
            }
        }

        if (array_key_exists("MetricIntros",$param) and $param["MetricIntros"] !== null) {
            $this->MetricIntros = [];
            foreach ($param["MetricIntros"] as $key => $value){
                $obj = new MetricIntro();
                $obj->deserialize($value);
                array_push($this->MetricIntros, $obj);
            }
        }
    }
}
