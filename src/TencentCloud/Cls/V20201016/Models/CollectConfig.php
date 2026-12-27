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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 采集配置信息
 *
 * @method string getName() 获取采集项名称，不能为空。
- Type=0：Pod 元数据名称，如 container_id、container_name、image_name、namespace、pod_uid、pod_name、pod_ip、cluster_id。
- Type=1：Pod Label Key。
- Type=2：节点元数据名称，仅支持 node_zone（可用区）、node_region（地域）、node_instance_type（实例机型）。
- Type=3：Node Label Key，例如 topology.kubernetes.io/zone。格式为 name 或 prefix/name；可选的 DNS 子域名前缀最长 253 个字符，名称为 1～63 个字符。
 * @method void setName(string $Name) 设置采集项名称，不能为空。
- Type=0：Pod 元数据名称，如 container_id、container_name、image_name、namespace、pod_uid、pod_name、pod_ip、cluster_id。
- Type=1：Pod Label Key。
- Type=2：节点元数据名称，仅支持 node_zone（可用区）、node_region（地域）、node_instance_type（实例机型）。
- Type=3：Node Label Key，例如 topology.kubernetes.io/zone。格式为 name 或 prefix/name；可选的 DNS 子域名前缀最长 253 个字符，名称为 1～63 个字符。
 */
class CollectConfig extends AbstractModel
{
    /**
     * @var string 采集项名称，不能为空。
- Type=0：Pod 元数据名称，如 container_id、container_name、image_name、namespace、pod_uid、pod_name、pod_ip、cluster_id。
- Type=1：Pod Label Key。
- Type=2：节点元数据名称，仅支持 node_zone（可用区）、node_region（地域）、node_instance_type（实例机型）。
- Type=3：Node Label Key，例如 topology.kubernetes.io/zone。格式为 name 或 prefix/name；可选的 DNS 子域名前缀最长 253 个字符，名称为 1～63 个字符。
     */
    public $Name;

    /**
     * @param string $Name 采集项名称，不能为空。
- Type=0：Pod 元数据名称，如 container_id、container_name、image_name、namespace、pod_uid、pod_name、pod_ip、cluster_id。
- Type=1：Pod Label Key。
- Type=2：节点元数据名称，仅支持 node_zone（可用区）、node_region（地域）、node_instance_type（实例机型）。
- Type=3：Node Label Key，例如 topology.kubernetes.io/zone。格式为 name 或 prefix/name；可选的 DNS 子域名前缀最长 253 个字符，名称为 1～63 个字符。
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
    }
}
