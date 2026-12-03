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
 * 按模型身份、评测类别和评测模板划分的对比分组，含当前执行记录与全部候选执行记录
 *
 * @method ComparisonModelIdentity getModel() 获取模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置模型身份
 * @method string getCategory() 获取评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method void setCategory(string $Category) 设置评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method ComparisonTemplateBrief getTemplate() 获取该分组使用的评测模板
 * @method void setTemplate(ComparisonTemplateBrief $Template) 设置该分组使用的评测模板
 * @method ComparisonTaskOption getCurrentTask() 获取当前用于对比的执行记录；请求未指定时取该分组排序第一的执行记录
 * @method void setCurrentTask(ComparisonTaskOption $CurrentTask) 设置当前用于对比的执行记录；请求未指定时取该分组排序第一的执行记录
 * @method array getTasks() 获取当前分组全部有权限、状态为 COMPLETED 的 execution 元信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTasks(array $Tasks) 设置当前分组全部有权限、状态为 COMPLETED 的 execution 元信息
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonTaskGroup extends AbstractModel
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
     * @var ComparisonTemplateBrief 该分组使用的评测模板
     */
    public $Template;

    /**
     * @var ComparisonTaskOption 当前用于对比的执行记录；请求未指定时取该分组排序第一的执行记录
     */
    public $CurrentTask;

    /**
     * @var array 当前分组全部有权限、状态为 COMPLETED 的 execution 元信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tasks;

    /**
     * @param ComparisonModelIdentity $Model 模型身份
     * @param string $Category 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     * @param ComparisonTemplateBrief $Template 该分组使用的评测模板
     * @param ComparisonTaskOption $CurrentTask 当前用于对比的执行记录；请求未指定时取该分组排序第一的执行记录
     * @param array $Tasks 当前分组全部有权限、状态为 COMPLETED 的 execution 元信息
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

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Template",$param) and $param["Template"] !== null) {
            $this->Template = new ComparisonTemplateBrief();
            $this->Template->deserialize($param["Template"]);
        }

        if (array_key_exists("CurrentTask",$param) and $param["CurrentTask"] !== null) {
            $this->CurrentTask = new ComparisonTaskOption();
            $this->CurrentTask->deserialize($param["CurrentTask"]);
        }

        if (array_key_exists("Tasks",$param) and $param["Tasks"] !== null) {
            $this->Tasks = [];
            foreach ($param["Tasks"] as $key => $value){
                $obj = new ComparisonTaskOption();
                $obj->deserialize($value);
                array_push($this->Tasks, $obj);
            }
        }
    }
}
