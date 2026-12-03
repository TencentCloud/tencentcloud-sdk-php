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
 * 模型的指标
 *
 * @method integer getModelIndex() 获取模型索引，从1开始
 * @method void setModelIndex(integer $ModelIndex) 设置模型索引，从1开始
 * @method array getDatasetScores() 获取该模型在所有数据集下的所有指标
 * @method void setDatasetScores(array $DatasetScores) 设置该模型在所有数据集下的所有指标
 * @method float getModelScore() 获取模型的分数
 * @method void setModelScore(float $ModelScore) 设置模型的分数
 * @method boolean getIsScoreInvalid() 获取该分数是否**无效**
 * @method void setIsScoreInvalid(boolean $IsScoreInvalid) 设置该分数是否**无效**
 * @method string getModelName() 获取模型名称
 * @method void setModelName(string $ModelName) 设置模型名称
 * @method string getFirstCompletionTime() 获取模型完成第一个评测集的时间
 * @method void setFirstCompletionTime(string $FirstCompletionTime) 设置模型完成第一个评测集的时间
 */
class ModelMetrics extends AbstractModel
{
    /**
     * @var integer 模型索引，从1开始
     */
    public $ModelIndex;

    /**
     * @var array 该模型在所有数据集下的所有指标
     */
    public $DatasetScores;

    /**
     * @var float 模型的分数
     */
    public $ModelScore;

    /**
     * @var boolean 该分数是否**无效**
     */
    public $IsScoreInvalid;

    /**
     * @var string 模型名称
     */
    public $ModelName;

    /**
     * @var string 模型完成第一个评测集的时间
     */
    public $FirstCompletionTime;

    /**
     * @param integer $ModelIndex 模型索引，从1开始
     * @param array $DatasetScores 该模型在所有数据集下的所有指标
     * @param float $ModelScore 模型的分数
     * @param boolean $IsScoreInvalid 该分数是否**无效**
     * @param string $ModelName 模型名称
     * @param string $FirstCompletionTime 模型完成第一个评测集的时间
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
        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }

        if (array_key_exists("DatasetScores",$param) and $param["DatasetScores"] !== null) {
            $this->DatasetScores = [];
            foreach ($param["DatasetScores"] as $key => $value){
                $obj = new ModelDatasetMetrics();
                $obj->deserialize($value);
                array_push($this->DatasetScores, $obj);
            }
        }

        if (array_key_exists("ModelScore",$param) and $param["ModelScore"] !== null) {
            $this->ModelScore = $param["ModelScore"];
        }

        if (array_key_exists("IsScoreInvalid",$param) and $param["IsScoreInvalid"] !== null) {
            $this->IsScoreInvalid = $param["IsScoreInvalid"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("FirstCompletionTime",$param) and $param["FirstCompletionTime"] !== null) {
            $this->FirstCompletionTime = $param["FirstCompletionTime"];
        }
    }
}
