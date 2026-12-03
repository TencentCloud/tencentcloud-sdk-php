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
 * 待评测模型服务的模型配置（名称、版本、卡型）
 *
 * @method string getName() 获取模型名称
 * @method void setName(string $Name) 设置模型名称
 * @method string getVersion() 获取模型版本
 * @method void setVersion(string $Version) 设置模型版本
 * @method string getGPUType() 获取模型部署使用的卡型
 * @method void setGPUType(string $GPUType) 设置模型部署使用的卡型
 * @method string getDescription() 获取模型描述
 * @method void setDescription(string $Description) 设置模型描述
 * @method string getModelInfoId() 获取创建响应和查询响应返回；单独修改模型时必填
 * @method void setModelInfoId(string $ModelInfoId) 设置创建响应和查询响应返回；单独修改模型时必填
 * @method string getSupplierId() 获取查询响应返回；单独修改模型时用于校验所属供应商
 * @method void setSupplierId(string $SupplierId) 设置查询响应返回；单独修改模型时用于校验所属供应商
 * @method UserBriefInfo getCreator() 获取创建者
 * @method void setCreator(UserBriefInfo $Creator) 设置创建者
 * @method string getUpdateTime() 获取更新时间
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间
 * @method string getCreateTime() 获取创建时间
 * @method void setCreateTime(string $CreateTime) 设置创建时间
 */
class EvalModelInfo extends AbstractModel
{
    /**
     * @var string 模型名称
     */
    public $Name;

    /**
     * @var string 模型版本
     */
    public $Version;

    /**
     * @var string 模型部署使用的卡型
     */
    public $GPUType;

    /**
     * @var string 模型描述
     */
    public $Description;

    /**
     * @var string 创建响应和查询响应返回；单独修改模型时必填
     */
    public $ModelInfoId;

    /**
     * @var string 查询响应返回；单独修改模型时用于校验所属供应商
     */
    public $SupplierId;

    /**
     * @var UserBriefInfo 创建者
     */
    public $Creator;

    /**
     * @var string 更新时间
     */
    public $UpdateTime;

    /**
     * @var string 创建时间
     */
    public $CreateTime;

    /**
     * @param string $Name 模型名称
     * @param string $Version 模型版本
     * @param string $GPUType 模型部署使用的卡型
     * @param string $Description 模型描述
     * @param string $ModelInfoId 创建响应和查询响应返回；单独修改模型时必填
     * @param string $SupplierId 查询响应返回；单独修改模型时用于校验所属供应商
     * @param UserBriefInfo $Creator 创建者
     * @param string $UpdateTime 更新时间
     * @param string $CreateTime 创建时间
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("GPUType",$param) and $param["GPUType"] !== null) {
            $this->GPUType = $param["GPUType"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ModelInfoId",$param) and $param["ModelInfoId"] !== null) {
            $this->ModelInfoId = $param["ModelInfoId"];
        }

        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = new UserBriefInfo();
            $this->Creator->deserialize($param["Creator"]);
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
