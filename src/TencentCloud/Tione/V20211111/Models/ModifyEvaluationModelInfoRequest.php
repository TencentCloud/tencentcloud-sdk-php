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
 * ModifyEvaluationModelInfo请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method Supplier getSupplier() 获取按供应商维度编辑时填写；与 ModelInfo 必须且只能填写一个
 * @method void setSupplier(Supplier $Supplier) 设置按供应商维度编辑时填写；与 ModelInfo 必须且只能填写一个
 * @method EvalModelInfo getModelInfo() 获取单独编辑模型时填写；与 Supplier 必须且只能填写一个
 * @method void setModelInfo(EvalModelInfo $ModelInfo) 设置单独编辑模型时填写；与 Supplier 必须且只能填写一个
 */
class ModifyEvaluationModelInfoRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var Supplier 按供应商维度编辑时填写；与 ModelInfo 必须且只能填写一个
     */
    public $Supplier;

    /**
     * @var EvalModelInfo 单独编辑模型时填写；与 Supplier 必须且只能填写一个
     */
    public $ModelInfo;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param Supplier $Supplier 按供应商维度编辑时填写；与 ModelInfo 必须且只能填写一个
     * @param EvalModelInfo $ModelInfo 单独编辑模型时填写；与 Supplier 必须且只能填写一个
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("Supplier",$param) and $param["Supplier"] !== null) {
            $this->Supplier = new Supplier();
            $this->Supplier->deserialize($param["Supplier"]);
        }

        if (array_key_exists("ModelInfo",$param) and $param["ModelInfo"] !== null) {
            $this->ModelInfo = new EvalModelInfo();
            $this->ModelInfo->deserialize($param["ModelInfo"]);
        }
    }
}
