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
 * 初始化模式下返回的模型身份及其关联的全部评测模板
 *
 * @method ComparisonModelIdentity getModel() 获取模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置模型身份
 * @method array getTemplates() 获取该模型身份关联的全部评测模板
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTemplates(array $Templates) 设置该模型身份关联的全部评测模板
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonModelTemplates extends AbstractModel
{
    /**
     * @var ComparisonModelIdentity 模型身份
     */
    public $Model;

    /**
     * @var array 该模型身份关联的全部评测模板
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Templates;

    /**
     * @param ComparisonModelIdentity $Model 模型身份
     * @param array $Templates 该模型身份关联的全部评测模板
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
