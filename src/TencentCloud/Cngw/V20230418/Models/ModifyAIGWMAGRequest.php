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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAIGWMAG请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例id</p>
 * @method string getMagId() 获取<p>MAG ID</p>
 * @method void setMagId(string $MagId) 设置<p>MAG ID</p>
 * @method string getName() 获取<p>MAG名称</p>
 * @method void setName(string $Name) 设置<p>MAG名称</p>
 * @method array getModelNames() 获取<p>模型名称列表</p>
 * @method void setModelNames(array $ModelNames) 设置<p>模型名称列表</p>
 * @method string getDescription() 获取<p>MAG描述</p>
 * @method void setDescription(string $Description) 设置<p>MAG描述</p>
 * @method array getAllowedModels() 获取<p>模型和供应商明细</p>
 * @method void setAllowedModels(array $AllowedModels) 设置<p>模型和供应商明细</p>
 */
class ModifyAIGWMAGRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MAG ID</p>
     */
    public $MagId;

    /**
     * @var string <p>MAG名称</p>
     */
    public $Name;

    /**
     * @var array <p>模型名称列表</p>
     */
    public $ModelNames;

    /**
     * @var string <p>MAG描述</p>
     */
    public $Description;

    /**
     * @var array <p>模型和供应商明细</p>
     */
    public $AllowedModels;

    /**
     * @param string $GatewayId <p>网关实例id</p>
     * @param string $MagId <p>MAG ID</p>
     * @param string $Name <p>MAG名称</p>
     * @param array $ModelNames <p>模型名称列表</p>
     * @param string $Description <p>MAG描述</p>
     * @param array $AllowedModels <p>模型和供应商明细</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("MagId",$param) and $param["MagId"] !== null) {
            $this->MagId = $param["MagId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }
    }
}
