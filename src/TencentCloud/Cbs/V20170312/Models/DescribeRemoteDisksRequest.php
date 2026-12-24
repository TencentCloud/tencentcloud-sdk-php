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
namespace TencentCloud\Cbs\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeRemoteDisks请求参数结构体
 *
 * @method array getFilters() 获取<p>过滤条件。此参数不支持与 RemoteDiskIds 同时指定。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。此参数不支持与 RemoteDiskIds 同时指定。</p>
 * @method array getRemoteDiskIds() 获取<p>一个或多个单副本SSD硬盘ID。此参数不支持与 Filters 同时指定。一次最多传入100个。</p>
 * @method void setRemoteDiskIds(array $RemoteDiskIds) 设置<p>一个或多个单副本SSD硬盘ID。此参数不支持与 Filters 同时指定。一次最多传入100个。</p>
 */
class DescribeRemoteDisksRequest extends AbstractModel
{
    /**
     * @var array <p>过滤条件。此参数不支持与 RemoteDiskIds 同时指定。</p>
     */
    public $Filters;

    /**
     * @var array <p>一个或多个单副本SSD硬盘ID。此参数不支持与 Filters 同时指定。一次最多传入100个。</p>
     */
    public $RemoteDiskIds;

    /**
     * @param array $Filters <p>过滤条件。此参数不支持与 RemoteDiskIds 同时指定。</p>
     * @param array $RemoteDiskIds <p>一个或多个单副本SSD硬盘ID。此参数不支持与 Filters 同时指定。一次最多传入100个。</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("RemoteDiskIds",$param) and $param["RemoteDiskIds"] !== null) {
            $this->RemoteDiskIds = $param["RemoteDiskIds"];
        }
    }
}
