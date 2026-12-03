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
namespace TencentCloud\Keewidb\V20220308\Models;
use TencentCloud\Common\AbstractModel;

/**
 * EnableReplicaReadonly请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID。</p>
 * @method array getReadonlyPolicy() 获取<p>只读路由策略。</p><p>枚举值：</p><ul><li>master： 表示只读路由至主节点。</li><li>replication： 表示只读路由至从节点。默认值为：replication。</li></ul>
 * @method void setReadonlyPolicy(array $ReadonlyPolicy) 设置<p>只读路由策略。</p><p>枚举值：</p><ul><li>master： 表示只读路由至主节点。</li><li>replication： 表示只读路由至从节点。默认值为：replication。</li></ul>
 */
class EnableReplicaReadonlyRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID。</p>
     */
    public $InstanceId;

    /**
     * @var array <p>只读路由策略。</p><p>枚举值：</p><ul><li>master： 表示只读路由至主节点。</li><li>replication： 表示只读路由至从节点。默认值为：replication。</li></ul>
     */
    public $ReadonlyPolicy;

    /**
     * @param string $InstanceId <p>实例ID。</p>
     * @param array $ReadonlyPolicy <p>只读路由策略。</p><p>枚举值：</p><ul><li>master： 表示只读路由至主节点。</li><li>replication： 表示只读路由至从节点。默认值为：replication。</li></ul>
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

        if (array_key_exists("ReadonlyPolicy",$param) and $param["ReadonlyPolicy"] !== null) {
            $this->ReadonlyPolicy = $param["ReadonlyPolicy"];
        }
    }
}
