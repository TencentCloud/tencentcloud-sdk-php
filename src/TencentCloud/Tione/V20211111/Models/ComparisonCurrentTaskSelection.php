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
 * 指定某个分组使用哪个执行记录作为当前对比对象
 *
 * @method ComparisonModelIdentity getModel() 获取模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置模型身份
 * @method string getCategory() 获取评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method void setCategory(string $Category) 设置评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method string getEvaluationTemplateId() 获取评测模板ID，与模型身份、评测类别共同定位一个对比分组
 * @method void setEvaluationTemplateId(string $EvaluationTemplateId) 设置评测模板ID，与模型身份、评测类别共同定位一个对比分组
 * @method string getTaskId() 获取该分组使用的执行记录ID；必须落在该分组的候选执行记录里，否则报参数错误
 * @method void setTaskId(string $TaskId) 设置该分组使用的执行记录ID；必须落在该分组的候选执行记录里，否则报参数错误
 * @method integer getModelIndex() 获取必须使用 Context 为当前 TaskId 返回的值，从 0 开始
 * @method void setModelIndex(integer $ModelIndex) 设置必须使用 Context 为当前 TaskId 返回的值，从 0 开始
 */
class ComparisonCurrentTaskSelection extends AbstractModel
{
    /**
     * @var ComparisonModelIdentity 模型身份
     */
    public $Model;

    /**
     * @var string 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     */
    public $Category;

    /**
     * @var string 评测模板ID，与模型身份、评测类别共同定位一个对比分组
     */
    public $EvaluationTemplateId;

    /**
     * @var string 该分组使用的执行记录ID；必须落在该分组的候选执行记录里，否则报参数错误
     */
    public $TaskId;

    /**
     * @var integer 必须使用 Context 为当前 TaskId 返回的值，从 0 开始
     */
    public $ModelIndex;

    /**
     * @param ComparisonModelIdentity $Model 模型身份
     * @param string $Category 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     * @param string $EvaluationTemplateId 评测模板ID，与模型身份、评测类别共同定位一个对比分组
     * @param string $TaskId 该分组使用的执行记录ID；必须落在该分组的候选执行记录里，否则报参数错误
     * @param integer $ModelIndex 必须使用 Context 为当前 TaskId 返回的值，从 0 开始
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

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("EvaluationTemplateId",$param) and $param["EvaluationTemplateId"] !== null) {
            $this->EvaluationTemplateId = $param["EvaluationTemplateId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }
    }
}
