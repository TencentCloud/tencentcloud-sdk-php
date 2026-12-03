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
 * 任务报告对比的模型列表项，按模型身份聚合模板任务的统计与模板清单
 *
 * @method ComparisonModelIdentity getModel() 获取模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置模型身份
 * @method array getCategories() 获取该模型身份出现过的评测类别，去重
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCategories(array $Categories) 设置该模型身份出现过的评测类别，去重
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTaskCount() 获取按 MainTaskId 去重后的逻辑任务数
 * @method void setTaskCount(integer $TaskCount) 设置按 MainTaskId 去重后的逻辑任务数
 * @method integer getCompletedTaskCount() 获取latest execution 状态为 COMPLETED 的逻辑任务数
 * @method void setCompletedTaskCount(integer $CompletedTaskCount) 设置latest execution 状态为 COMPLETED 的逻辑任务数
 * @method string getLatestEvaluationTime() 获取该模型身份下已完成执行记录的最近结束时间
 * @method void setLatestEvaluationTime(string $LatestEvaluationTime) 设置该模型身份下已完成执行记录的最近结束时间
 * @method array getTemplates() 获取该模型身份关联过的评测模板，按评测类别加模板ID去重，名称取最近一次快照
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTemplates(array $Templates) 设置该模型身份关联过的评测模板，按评测类别加模板ID去重，名称取最近一次快照
注意：此字段可能返回 null，表示取不到有效值。
 */
class EvaluationComparisonModelSummary extends AbstractModel
{
    /**
     * @var ComparisonModelIdentity 模型身份
     */
    public $Model;

    /**
     * @var array 该模型身份出现过的评测类别，去重
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Categories;

    /**
     * @var integer 按 MainTaskId 去重后的逻辑任务数
     */
    public $TaskCount;

    /**
     * @var integer latest execution 状态为 COMPLETED 的逻辑任务数
     */
    public $CompletedTaskCount;

    /**
     * @var string 该模型身份下已完成执行记录的最近结束时间
     */
    public $LatestEvaluationTime;

    /**
     * @var array 该模型身份关联过的评测模板，按评测类别加模板ID去重，名称取最近一次快照
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Templates;

    /**
     * @param ComparisonModelIdentity $Model 模型身份
     * @param array $Categories 该模型身份出现过的评测类别，去重
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TaskCount 按 MainTaskId 去重后的逻辑任务数
     * @param integer $CompletedTaskCount latest execution 状态为 COMPLETED 的逻辑任务数
     * @param string $LatestEvaluationTime 该模型身份下已完成执行记录的最近结束时间
     * @param array $Templates 该模型身份关联过的评测模板，按评测类别加模板ID去重，名称取最近一次快照
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new ComparisonModelIdentity();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("Categories",$param) and $param["Categories"] !== null) {
            $this->Categories = $param["Categories"];
        }

        if (array_key_exists("TaskCount",$param) and $param["TaskCount"] !== null) {
            $this->TaskCount = $param["TaskCount"];
        }

        if (array_key_exists("CompletedTaskCount",$param) and $param["CompletedTaskCount"] !== null) {
            $this->CompletedTaskCount = $param["CompletedTaskCount"];
        }

        if (array_key_exists("LatestEvaluationTime",$param) and $param["LatestEvaluationTime"] !== null) {
            $this->LatestEvaluationTime = $param["LatestEvaluationTime"];
        }

        if (array_key_exists("Templates",$param) and $param["Templates"] !== null) {
            $this->Templates = [];
            foreach ($param["Templates"] as $key => $value){
                $obj = new ComparisonTemplateBrief();
                $obj->deserialize($value);
                array_push($this->Templates, $obj);
            }
        }
    }
}
