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
namespace TencentCloud\Cetcd\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteEtcdSnapshot请求参数结构体
 *
 * @method string getInstanceId() 获取<p>etcd实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>etcd实例id</p>
 * @method string getSnapshotName() 获取<p>快照名称</p>
 * @method void setSnapshotName(string $SnapshotName) 设置<p>快照名称</p>
 */
class DeleteEtcdSnapshotRequest extends AbstractModel
{
    /**
     * @var string <p>etcd实例id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>快照名称</p>
     */
    public $SnapshotName;

    /**
     * @param string $InstanceId <p>etcd实例id</p>
     * @param string $SnapshotName <p>快照名称</p>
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

        if (array_key_exists("SnapshotName",$param) and $param["SnapshotName"] !== null) {
            $this->SnapshotName = $param["SnapshotName"];
        }
    }
}
