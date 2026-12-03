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
 * 显式模板模式下某个模型身份选中的评测模板
 *
 * @method ComparisonModelIdentity getModel() 获取模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置模型身份
 * @method array getEvaluationTemplateIds() 获取显式选择；空列表表示该模型明确不选择任何模板
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationTemplateIds(array $EvaluationTemplateIds) 设置显式选择；空列表表示该模型明确不选择任何模板
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonModelTemplateSelection extends AbstractModel
{
    /**
     * @var ComparisonModelIdentity 模型身份
     */
    public $Model;

    /**
     * @var array 显式选择；空列表表示该模型明确不选择任何模板
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationTemplateIds;

    /**
     * @param ComparisonModelIdentity $Model 模型身份
     * @param array $EvaluationTemplateIds 显式选择；空列表表示该模型明确不选择任何模板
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

        if (array_key_exists("EvaluationTemplateIds",$param) and $param["EvaluationTemplateIds"] !== null) {
            $this->EvaluationTemplateIds = $param["EvaluationTemplateIds"];
        }
    }
}
