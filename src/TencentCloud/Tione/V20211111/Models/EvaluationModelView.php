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
 * 按模型维度展示的配置管理记录
 *
 * @method EvalModelInfo getModelInfo() 获取模型配置
 * @method void setModelInfo(EvalModelInfo $ModelInfo) 设置模型配置
 * @method EvaluationModelSupplierBrief getSupplier() 获取该模型所属供应商的非敏感摘要
 * @method void setSupplier(EvaluationModelSupplierBrief $Supplier) 设置该模型所属供应商的非敏感摘要
 */
class EvaluationModelView extends AbstractModel
{
    /**
     * @var EvalModelInfo 模型配置
     */
    public $ModelInfo;

    /**
     * @var EvaluationModelSupplierBrief 该模型所属供应商的非敏感摘要
     */
    public $Supplier;

    /**
     * @param EvalModelInfo $ModelInfo 模型配置
     * @param EvaluationModelSupplierBrief $Supplier 该模型所属供应商的非敏感摘要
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
        if (array_key_exists("ModelInfo",$param) and $param["ModelInfo"] !== null) {
            $this->ModelInfo = new EvalModelInfo();
            $this->ModelInfo->deserialize($param["ModelInfo"]);
        }

        if (array_key_exists("Supplier",$param) and $param["Supplier"] !== null) {
            $this->Supplier = new EvaluationModelSupplierBrief();
            $this->Supplier->deserialize($param["Supplier"]);
        }
    }
}
