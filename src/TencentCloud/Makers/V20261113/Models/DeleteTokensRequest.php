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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteTokens请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method array getTokenIds() 获取<p>要删除的 Token ID 列表</p>
 * @method void setTokenIds(array $TokenIds) 设置<p>要删除的 Token ID 列表</p>
 * @method string getTenantId() 获取<p>租户 ID。传了就作废该租户下的全部子 Token</p>
 * @method void setTenantId(string $TenantId) 设置<p>租户 ID。传了就作废该租户下的全部子 Token</p>
 */
class DeleteTokensRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var array <p>要删除的 Token ID 列表</p>
     */
    public $TokenIds;

    /**
     * @var string <p>租户 ID。传了就作废该租户下的全部子 Token</p>
     */
    public $TenantId;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param array $TokenIds <p>要删除的 Token ID 列表</p>
     * @param string $TenantId <p>租户 ID。传了就作废该租户下的全部子 Token</p>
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

        if (array_key_exists("TokenIds",$param) and $param["TokenIds"] !== null) {
            $this->TokenIds = $param["TokenIds"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }
    }
}
