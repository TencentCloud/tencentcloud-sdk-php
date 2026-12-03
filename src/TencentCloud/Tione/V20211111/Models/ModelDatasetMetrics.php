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
 * 模型-数据集-指标
 *
 * @method integer getDatasetIndex() 获取评测集索引，从1开始
 * @method void setDatasetIndex(integer $DatasetIndex) 设置评测集索引，从1开始
 * @method float getDatasetScore() 获取该模型在该数据集上的分数
 * @method void setDatasetScore(float $DatasetScore) 设置该模型在该数据集上的分数
 * @method boolean getIsScoreInvalid() 获取该分数是否无效
 * @method void setIsScoreInvalid(boolean $IsScoreInvalid) 设置该分数是否无效
 * @method float getDatasetWeight() 获取这个评测集占模型总分的权重，0~1的数字
 * @method void setDatasetWeight(float $DatasetWeight) 设置这个评测集占模型总分的权重，0~1的数字
 * @method array getMetricsAndWeights() 获取该模型在该数据集下的所有指标和权重
 * @method void setMetricsAndWeights(array $MetricsAndWeights) 设置该模型在该数据集下的所有指标和权重
 * @method string getFailureCode() 获取失败的错误码
 * @method void setFailureCode(string $FailureCode) 设置失败的错误码
 * @method string getFailureReason() 获取失败的错误信息
 * @method void setFailureReason(string $FailureReason) 设置失败的错误信息
 * @method string getStatus() 获取透传对应模型、对应数据集的（Subject 为 `MODEL_DATASET`） Event 的 Status
 * @method void setStatus(string $Status) 设置透传对应模型、对应数据集的（Subject 为 `MODEL_DATASET`） Event 的 Status
 * @method string getDatasetName() 获取数据集名称
 * @method void setDatasetName(string $DatasetName) 设置数据集名称
 * @method string getDatasetType() 获取数据集类型
 * @method void setDatasetType(string $DatasetType) 设置数据集类型
 */
class ModelDatasetMetrics extends AbstractModel
{
    /**
     * @var integer 评测集索引，从1开始
     */
    public $DatasetIndex;

    /**
     * @var float 该模型在该数据集上的分数
     */
    public $DatasetScore;

    /**
     * @var boolean 该分数是否无效
     */
    public $IsScoreInvalid;

    /**
     * @var float 这个评测集占模型总分的权重，0~1的数字
     */
    public $DatasetWeight;

    /**
     * @var array 该模型在该数据集下的所有指标和权重
     */
    public $MetricsAndWeights;

    /**
     * @var string 失败的错误码
     */
    public $FailureCode;

    /**
     * @var string 失败的错误信息
     */
    public $FailureReason;

    /**
     * @var string 透传对应模型、对应数据集的（Subject 为 `MODEL_DATASET`） Event 的 Status
     */
    public $Status;

    /**
     * @var string 数据集名称
     */
    public $DatasetName;

    /**
     * @var string 数据集类型
     */
    public $DatasetType;

    /**
     * @param integer $DatasetIndex 评测集索引，从1开始
     * @param float $DatasetScore 该模型在该数据集上的分数
     * @param boolean $IsScoreInvalid 该分数是否无效
     * @param float $DatasetWeight 这个评测集占模型总分的权重，0~1的数字
     * @param array $MetricsAndWeights 该模型在该数据集下的所有指标和权重
     * @param string $FailureCode 失败的错误码
     * @param string $FailureReason 失败的错误信息
     * @param string $Status 透传对应模型、对应数据集的（Subject 为 `MODEL_DATASET`） Event 的 Status
     * @param string $DatasetName 数据集名称
     * @param string $DatasetType 数据集类型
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
        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("DatasetScore",$param) and $param["DatasetScore"] !== null) {
            $this->DatasetScore = $param["DatasetScore"];
        }

        if (array_key_exists("IsScoreInvalid",$param) and $param["IsScoreInvalid"] !== null) {
            $this->IsScoreInvalid = $param["IsScoreInvalid"];
        }

        if (array_key_exists("DatasetWeight",$param) and $param["DatasetWeight"] !== null) {
            $this->DatasetWeight = $param["DatasetWeight"];
        }

        if (array_key_exists("MetricsAndWeights",$param) and $param["MetricsAndWeights"] !== null) {
            $this->MetricsAndWeights = [];
            foreach ($param["MetricsAndWeights"] as $key => $value){
                $obj = new JudgedMetricAndWeight();
                $obj->deserialize($value);
                array_push($this->MetricsAndWeights, $obj);
            }
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("DatasetType",$param) and $param["DatasetType"] !== null) {
            $this->DatasetType = $param["DatasetType"];
        }
    }
}
