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
 * DescribeLLMAPIConnectivity请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method ThirdPartyAPIInfo getThirdPartyAPIInfo() 获取<p>评测第三方url及鉴权信息</p>
 * @method void setThirdPartyAPIInfo(ThirdPartyAPIInfo $ThirdPartyAPIInfo) 设置<p>评测第三方url及鉴权信息</p>
 * @method string getInferParam() 获取<p>评测时所需推理参数</p>
 * @method void setInferParam(string $InferParam) 设置<p>评测时所需推理参数</p>
 * @method string getModelName() 获取<p>模型名称</p>
 * @method void setModelName(string $ModelName) 设置<p>模型名称</p>
 * @method string getSupplierId() 获取配置管理模式的供应商 ID；与 ModelInfoId 同时填写，后端读取保存的鉴权信息
 * @method void setSupplierId(string $SupplierId) 设置配置管理模式的供应商 ID；与 ModelInfoId 同时填写，后端读取保存的鉴权信息
 * @method string getModelInfoId() 获取配置管理模式的模型 ID；与 SupplierId 同时填写
 * @method void setModelInfoId(string $ModelInfoId) 设置配置管理模式的模型 ID；与 SupplierId 同时填写
 */
class DescribeLLMAPIConnectivityRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var ThirdPartyAPIInfo <p>评测第三方url及鉴权信息</p>
     */
    public $ThirdPartyAPIInfo;

    /**
     * @var string <p>评测时所需推理参数</p>
     */
    public $InferParam;

    /**
     * @var string <p>模型名称</p>
     */
    public $ModelName;

    /**
     * @var string 配置管理模式的供应商 ID；与 ModelInfoId 同时填写，后端读取保存的鉴权信息
     */
    public $SupplierId;

    /**
     * @var string 配置管理模式的模型 ID；与 SupplierId 同时填写
     */
    public $ModelInfoId;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param ThirdPartyAPIInfo $ThirdPartyAPIInfo <p>评测第三方url及鉴权信息</p>
     * @param string $InferParam <p>评测时所需推理参数</p>
     * @param string $ModelName <p>模型名称</p>
     * @param string $SupplierId 配置管理模式的供应商 ID；与 ModelInfoId 同时填写，后端读取保存的鉴权信息
     * @param string $ModelInfoId 配置管理模式的模型 ID；与 SupplierId 同时填写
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

        if (array_key_exists("ThirdPartyAPIInfo",$param) and $param["ThirdPartyAPIInfo"] !== null) {
            $this->ThirdPartyAPIInfo = new ThirdPartyAPIInfo();
            $this->ThirdPartyAPIInfo->deserialize($param["ThirdPartyAPIInfo"]);
        }

        if (array_key_exists("InferParam",$param) and $param["InferParam"] !== null) {
            $this->InferParam = $param["InferParam"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }

        if (array_key_exists("ModelInfoId",$param) and $param["ModelInfoId"] !== null) {
            $this->ModelInfoId = $param["ModelInfoId"];
        }
    }
}
