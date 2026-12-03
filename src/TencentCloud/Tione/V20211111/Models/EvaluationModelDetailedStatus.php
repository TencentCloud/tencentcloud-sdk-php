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
 * 评测任务的模型是否已评测的状态
 *
 * @method string getModelName() 获取模型名
 * @method void setModelName(string $ModelName) 设置模型名
 * @method integer getModelIndex() 获取模型索引，从1开始
 * @method void setModelIndex(integer $ModelIndex) 设置模型索引，从1开始
 * @method string getStatus() 获取该模型的评测状态，和ObjevalEvent保持一致
 * @method void setStatus(string $Status) 设置该模型的评测状态，和ObjevalEvent保持一致
 * @method array getDatasetStatuses() 获取模型下数据集的评测状态
 * @method void setDatasetStatuses(array $DatasetStatuses) 设置模型下数据集的评测状态
 */
class EvaluationModelDetailedStatus extends AbstractModel
{
    /**
     * @var string 模型名
     */
    public $ModelName;

    /**
     * @var integer 模型索引，从1开始
     */
    public $ModelIndex;

    /**
     * @var string 该模型的评测状态，和ObjevalEvent保持一致
     */
    public $Status;

    /**
     * @var array 模型下数据集的评测状态
     */
    public $DatasetStatuses;

    /**
     * @param string $ModelName 模型名
     * @param integer $ModelIndex 模型索引，从1开始
     * @param string $Status 该模型的评测状态，和ObjevalEvent保持一致
     * @param array $DatasetStatuses 模型下数据集的评测状态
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
        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DatasetStatuses",$param) and $param["DatasetStatuses"] !== null) {
            $this->DatasetStatuses = [];
            foreach ($param["DatasetStatuses"] as $key => $value){
                $obj = new EvaluationDatasetDetailedStatus();
                $obj->deserialize($value);
                array_push($this->DatasetStatuses, $obj);
            }
        }
    }
}
