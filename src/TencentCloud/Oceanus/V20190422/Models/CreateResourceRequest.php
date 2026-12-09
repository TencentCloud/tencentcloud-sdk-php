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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateResource请求参数结构体
 *
 * @method ResourceLoc getResourceLoc() 获取<p>资源位置</p>
 * @method void setResourceLoc(ResourceLoc $ResourceLoc) 设置<p>资源位置</p>
 * @method integer getResourceType() 获取<p>资源类型。目前只支持 JAR，取值为 1</p>
 * @method void setResourceType(integer $ResourceType) 设置<p>资源类型。目前只支持 JAR，取值为 1</p>
 * @method string getRemark() 获取<p>资源描述</p>
 * @method void setRemark(string $Remark) 设置<p>资源描述</p>
 * @method string getName() 获取<p>资源名称</p>
 * @method void setName(string $Name) 设置<p>资源名称</p>
 * @method string getResourceConfigRemark() 获取<p>资源版本描述</p>
 * @method void setResourceConfigRemark(string $ResourceConfigRemark) 设置<p>资源版本描述</p>
 * @method string getFolderId() 获取<p>目录ID</p>
 * @method void setFolderId(string $FolderId) 设置<p>目录ID</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 */
class CreateResourceRequest extends AbstractModel
{
    /**
     * @var ResourceLoc <p>资源位置</p>
     */
    public $ResourceLoc;

    /**
     * @var integer <p>资源类型。目前只支持 JAR，取值为 1</p>
     */
    public $ResourceType;

    /**
     * @var string <p>资源描述</p>
     */
    public $Remark;

    /**
     * @var string <p>资源名称</p>
     */
    public $Name;

    /**
     * @var string <p>资源版本描述</p>
     */
    public $ResourceConfigRemark;

    /**
     * @var string <p>目录ID</p>
     */
    public $FolderId;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @param ResourceLoc $ResourceLoc <p>资源位置</p>
     * @param integer $ResourceType <p>资源类型。目前只支持 JAR，取值为 1</p>
     * @param string $Remark <p>资源描述</p>
     * @param string $Name <p>资源名称</p>
     * @param string $ResourceConfigRemark <p>资源版本描述</p>
     * @param string $FolderId <p>目录ID</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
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
        if (array_key_exists("ResourceLoc",$param) and $param["ResourceLoc"] !== null) {
            $this->ResourceLoc = new ResourceLoc();
            $this->ResourceLoc->deserialize($param["ResourceLoc"]);
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ResourceConfigRemark",$param) and $param["ResourceConfigRemark"] !== null) {
            $this->ResourceConfigRemark = $param["ResourceConfigRemark"];
        }

        if (array_key_exists("FolderId",$param) and $param["FolderId"] !== null) {
            $this->FolderId = $param["FolderId"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }
    }
}
