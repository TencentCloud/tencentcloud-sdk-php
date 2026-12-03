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
 * 评测内置数据集类别
 *
 * @method string getCategory() 获取评测集类别
 * @method void setCategory(string $Category) 设置评测集类别
 * @method array getObjectiveDatasets() 获取内置客观评测集
 * @method void setObjectiveDatasets(array $ObjectiveDatasets) 设置内置客观评测集
 * @method array getEntries() 获取子类别
 * @method void setEntries(array $Entries) 设置子类别
 */
class EvaluationDatasetCategoryEntry extends AbstractModel
{
    /**
     * @var string 评测集类别
     */
    public $Category;

    /**
     * @var array 内置客观评测集
     */
    public $ObjectiveDatasets;

    /**
     * @var array 子类别
     */
    public $Entries;

    /**
     * @param string $Category 评测集类别
     * @param array $ObjectiveDatasets 内置客观评测集
     * @param array $Entries 子类别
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
        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("ObjectiveDatasets",$param) and $param["ObjectiveDatasets"] !== null) {
            $this->ObjectiveDatasets = [];
            foreach ($param["ObjectiveDatasets"] as $key => $value){
                $obj = new BuiltInEvaluationDataset();
                $obj->deserialize($value);
                array_push($this->ObjectiveDatasets, $obj);
            }
        }

        if (array_key_exists("Entries",$param) and $param["Entries"] !== null) {
            $this->Entries = [];
            foreach ($param["Entries"] as $key => $value){
                $obj = new EvaluationDatasetCategoryEntry();
                $obj->deserialize($value);
                array_push($this->Entries, $obj);
            }
        }
    }
}
