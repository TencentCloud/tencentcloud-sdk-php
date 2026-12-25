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
 * 资源组节点信息
 *
 * @method string getInstanceId() 获取<p>资源组节点ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>资源组节点ID</p>
 * @method string getInstanceName() 获取<p>资源组节点名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>资源组节点名称</p>
 */
class ResourceInstanceInfo extends AbstractModel
{
    /**
     * @var string <p>资源组节点ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>资源组节点名称</p>
     */
    public $InstanceName;

    /**
     * @param string $InstanceId <p>资源组节点ID</p>
     * @param string $InstanceName <p>资源组节点名称</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }
    }
}
