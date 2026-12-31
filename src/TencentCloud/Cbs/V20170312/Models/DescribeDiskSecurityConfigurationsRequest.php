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
 * DescribeDiskSecurityConfigurations请求参数结构体
 *
 * @method array getConfigurationTypes() 获取<p>额外返回的配置类型列表；当前唯一合法值为 DEFAULT_ENCRYPTION。只选择额外返回的配置，不过滤两个旧列表。</p>
 * @method void setConfigurationTypes(array $ConfigurationTypes) 设置<p>额外返回的配置类型列表；当前唯一合法值为 DEFAULT_ENCRYPTION。只选择额外返回的配置，不过滤两个旧列表。</p>
 */
class DescribeDiskSecurityConfigurationsRequest extends AbstractModel
{
    /**
     * @var array <p>额外返回的配置类型列表；当前唯一合法值为 DEFAULT_ENCRYPTION。只选择额外返回的配置，不过滤两个旧列表。</p>
     */
    public $ConfigurationTypes;

    /**
     * @param array $ConfigurationTypes <p>额外返回的配置类型列表；当前唯一合法值为 DEFAULT_ENCRYPTION。只选择额外返回的配置，不过滤两个旧列表。</p>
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
        if (array_key_exists("ConfigurationTypes",$param) and $param["ConfigurationTypes"] !== null) {
            $this->ConfigurationTypes = $param["ConfigurationTypes"];
        }
    }
}
