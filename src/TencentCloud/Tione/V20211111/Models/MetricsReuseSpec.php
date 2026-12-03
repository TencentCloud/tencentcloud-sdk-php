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
 * 评测复用指标的配置
 *
 * @method string getTaskId() 获取评测ID
 * @method void setTaskId(string $TaskId) 设置评测ID
 * @method string getTaskName() 获取评测名称
 * @method void setTaskName(string $TaskName) 设置评测名称
 * @method string getModelName() 获取被复用的模型名称
 * @method void setModelName(string $ModelName) 设置被复用的模型名称
 * @method string getDatasetName() 获取被复用的数据集名称
 * @method void setDatasetName(string $DatasetName) 设置被复用的数据集名称
 * @method array getAttachments() 获取用户复用的指标
 * @method void setAttachments(array $Attachments) 设置用户复用的指标
 * @method string getPerformanceEvaluationConfigName() 获取性能评测复用：复用该任务下该模型的哪个压测配置（PerformanceEvaluationConfig.Name）的全部结果
 * @method void setPerformanceEvaluationConfigName(string $PerformanceEvaluationConfigName) 设置性能评测复用：复用该任务下该模型的哪个压测配置（PerformanceEvaluationConfig.Name）的全部结果
 */
class MetricsReuseSpec extends AbstractModel
{
    /**
     * @var string 评测ID
     */
    public $TaskId;

    /**
     * @var string 评测名称
     */
    public $TaskName;

    /**
     * @var string 被复用的模型名称
     */
    public $ModelName;

    /**
     * @var string 被复用的数据集名称
     */
    public $DatasetName;

    /**
     * @var array 用户复用的指标
     */
    public $Attachments;

    /**
     * @var string 性能评测复用：复用该任务下该模型的哪个压测配置（PerformanceEvaluationConfig.Name）的全部结果
     */
    public $PerformanceEvaluationConfigName;

    /**
     * @param string $TaskId 评测ID
     * @param string $TaskName 评测名称
     * @param string $ModelName 被复用的模型名称
     * @param string $DatasetName 被复用的数据集名称
     * @param array $Attachments 用户复用的指标
     * @param string $PerformanceEvaluationConfigName 性能评测复用：复用该任务下该模型的哪个压测配置（PerformanceEvaluationConfig.Name）的全部结果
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("Attachments",$param) and $param["Attachments"] !== null) {
            $this->Attachments = [];
            foreach ($param["Attachments"] as $key => $value){
                $obj = new EvaluationEventAttachment();
                $obj->deserialize($value);
                array_push($this->Attachments, $obj);
            }
        }

        if (array_key_exists("PerformanceEvaluationConfigName",$param) and $param["PerformanceEvaluationConfigName"] !== null) {
            $this->PerformanceEvaluationConfigName = $param["PerformanceEvaluationConfigName"];
        }
    }
}
