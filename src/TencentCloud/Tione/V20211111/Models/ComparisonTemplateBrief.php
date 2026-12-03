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
 * 模型对比中的评测模板摘要
 *
 * @method string getEvaluationTemplateId() 获取评测模板ID
 * @method void setEvaluationTemplateId(string $EvaluationTemplateId) 设置评测模板ID
 * @method string getName() 获取评测模板名称，取任务创建时的名称快照；模板改名或删除后仍按创建时的名称展示
 * @method void setName(string $Name) 设置评测模板名称，取任务创建时的名称快照；模板改名或删除后仍按创建时的名称展示
 * @method string getCategory() 获取评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method void setCategory(string $Category) 设置评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 */
class ComparisonTemplateBrief extends AbstractModel
{
    /**
     * @var string 评测模板ID
     */
    public $EvaluationTemplateId;

    /**
     * @var string 评测模板名称，取任务创建时的名称快照；模板改名或删除后仍按创建时的名称展示
     */
    public $Name;

    /**
     * @var string 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     */
    public $Category;

    /**
     * @param string $EvaluationTemplateId 评测模板ID
     * @param string $Name 评测模板名称，取任务创建时的名称快照；模板改名或删除后仍按创建时的名称展示
     * @param string $Category 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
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
        if (array_key_exists("EvaluationTemplateId",$param) and $param["EvaluationTemplateId"] !== null) {
            $this->EvaluationTemplateId = $param["EvaluationTemplateId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }
    }
}
