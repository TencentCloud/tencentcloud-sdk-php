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
 * 评测任务的模型下数据集是否已评测的状态
 *
 * @method string getDatasetName() 获取数据集名称
 * @method void setDatasetName(string $DatasetName) 设置数据集名称
 * @method integer getDatasetIndex() 获取数据集索引，从1开始
 * @method void setDatasetIndex(integer $DatasetIndex) 设置数据集索引，从1开始
 * @method string getStatus() 获取评测状态，和ObjevalEvent保持一致
 * @method void setStatus(string $Status) 设置评测状态，和ObjevalEvent保持一致
 */
class EvaluationDatasetDetailedStatus extends AbstractModel
{
    /**
     * @var string 数据集名称
     */
    public $DatasetName;

    /**
     * @var integer 数据集索引，从1开始
     */
    public $DatasetIndex;

    /**
     * @var string 评测状态，和ObjevalEvent保持一致
     */
    public $Status;

    /**
     * @param string $DatasetName 数据集名称
     * @param integer $DatasetIndex 数据集索引，从1开始
     * @param string $Status 评测状态，和ObjevalEvent保持一致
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
        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
