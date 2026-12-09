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
 * CreateResourceConfig请求参数结构体
 *
 * @method string getResourceId() 获取<p>资源ID</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID</p>
 * @method ResourceLoc getResourceLoc() 获取<p>位置信息</p>
 * @method void setResourceLoc(ResourceLoc $ResourceLoc) 设置<p>位置信息</p>
 * @method string getRemark() 获取<p>资源描述信息</p>
 * @method void setRemark(string $Remark) 设置<p>资源描述信息</p>
 * @method integer getAutoDelete() 获取<p>1： 资源版本达到上限，自动删除最早可删除的版本</p>
 * @method void setAutoDelete(integer $AutoDelete) 设置<p>1： 资源版本达到上限，自动删除最早可删除的版本</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 */
class CreateResourceConfigRequest extends AbstractModel
{
    /**
     * @var string <p>资源ID</p>
     */
    public $ResourceId;

    /**
     * @var ResourceLoc <p>位置信息</p>
     */
    public $ResourceLoc;

    /**
     * @var string <p>资源描述信息</p>
     */
    public $Remark;

    /**
     * @var integer <p>1： 资源版本达到上限，自动删除最早可删除的版本</p>
     */
    public $AutoDelete;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @param string $ResourceId <p>资源ID</p>
     * @param ResourceLoc $ResourceLoc <p>位置信息</p>
     * @param string $Remark <p>资源描述信息</p>
     * @param integer $AutoDelete <p>1： 资源版本达到上限，自动删除最早可删除的版本</p>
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceLoc",$param) and $param["ResourceLoc"] !== null) {
            $this->ResourceLoc = new ResourceLoc();
            $this->ResourceLoc->deserialize($param["ResourceLoc"]);
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("AutoDelete",$param) and $param["AutoDelete"] !== null) {
            $this->AutoDelete = $param["AutoDelete"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }
    }
}
