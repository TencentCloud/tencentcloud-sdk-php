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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeConfigGroupVersionDetail请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID。</p>
 * @method string getVersionId() 获取<p>版本 ID。VersionId 在创建版本接口（CreateConfigGroupVersion）的出参中会返回。也可通过查询配置组版本列表接口（DescribeConfigGroupVersions）获取。</p>
 * @method void setVersionId(string $VersionId) 设置<p>版本 ID。VersionId 在创建版本接口（CreateConfigGroupVersion）的出参中会返回。也可通过查询配置组版本列表接口（DescribeConfigGroupVersions）获取。</p>
 */
class DescribeConfigGroupVersionDetailRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>版本 ID。VersionId 在创建版本接口（CreateConfigGroupVersion）的出参中会返回。也可通过查询配置组版本列表接口（DescribeConfigGroupVersions）获取。</p>
     */
    public $VersionId;

    /**
     * @param string $ZoneId <p>站点 ID。</p>
     * @param string $VersionId <p>版本 ID。VersionId 在创建版本接口（CreateConfigGroupVersion）的出参中会返回。也可通过查询配置组版本列表接口（DescribeConfigGroupVersions）获取。</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
