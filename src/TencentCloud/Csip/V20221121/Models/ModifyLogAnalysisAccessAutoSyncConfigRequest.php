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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyLogAnalysisAccessAutoSyncConfig请求参数结构体
 *
 * @method boolean getEnabled() 获取<p>自动同步开关。true：开启或更新策略；false：关闭自动同步（关闭时仅传 Enabled 即可）</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>自动同步开关。true：开启或更新策略；false：关闭自动同步（关闭时仅传 Enabled 即可）</p>
 * @method integer getSourceAppId() 获取<p>作为配置模板的源账号 AppId（Enabled=true 时必填，与 SourceMemberId 二选一或同时传入）</p>
 * @method void setSourceAppId(integer $SourceAppId) 设置<p>作为配置模板的源账号 AppId（Enabled=true 时必填，与 SourceMemberId 二选一或同时传入）</p>
 * @method string getAccountScope() 获取<p>自动同步目标账号范围。ALL：集团内全部成员账号（含后续新纳管账号）；SPECIFIED：指定 TargetAppIds + 后续新纳管账号</p>
 * @method void setAccountScope(string $AccountScope) 设置<p>自动同步目标账号范围。ALL：集团内全部成员账号（含后续新纳管账号）；SPECIFIED：指定 TargetAppIds + 后续新纳管账号</p>
 * @method integer getSyncMode() 获取<p>同步模式。1：仅同步未配置的账号；2：全部覆盖（默认 2）</p>
 * @method void setSyncMode(integer $SyncMode) 设置<p>同步模式。1：仅同步未配置的账号；2：全部覆盖（默认 2）</p>
 * @method boolean getSyncStorageLanguage() 获取<p>是否连带同步存储语言配置，默认 false</p>
 * @method void setSyncStorageLanguage(boolean $SyncStorageLanguage) 设置<p>是否连带同步存储语言配置，默认 false</p>
 * @method array getTargetAppIds() 获取<p>显式指定的存量目标成员 AppId 列表（可选）</p>
 * @method void setTargetAppIds(array $TargetAppIds) 设置<p>显式指定的存量目标成员 AppId 列表（可选）</p>
 */
class ModifyLogAnalysisAccessAutoSyncConfigRequest extends AbstractModel
{
    /**
     * @var boolean <p>自动同步开关。true：开启或更新策略；false：关闭自动同步（关闭时仅传 Enabled 即可）</p>
     */
    public $Enabled;

    /**
     * @var integer <p>作为配置模板的源账号 AppId（Enabled=true 时必填，与 SourceMemberId 二选一或同时传入）</p>
     */
    public $SourceAppId;

    /**
     * @var string <p>自动同步目标账号范围。ALL：集团内全部成员账号（含后续新纳管账号）；SPECIFIED：指定 TargetAppIds + 后续新纳管账号</p>
     */
    public $AccountScope;

    /**
     * @var integer <p>同步模式。1：仅同步未配置的账号；2：全部覆盖（默认 2）</p>
     */
    public $SyncMode;

    /**
     * @var boolean <p>是否连带同步存储语言配置，默认 false</p>
     */
    public $SyncStorageLanguage;

    /**
     * @var array <p>显式指定的存量目标成员 AppId 列表（可选）</p>
     */
    public $TargetAppIds;

    /**
     * @param boolean $Enabled <p>自动同步开关。true：开启或更新策略；false：关闭自动同步（关闭时仅传 Enabled 即可）</p>
     * @param integer $SourceAppId <p>作为配置模板的源账号 AppId（Enabled=true 时必填，与 SourceMemberId 二选一或同时传入）</p>
     * @param string $AccountScope <p>自动同步目标账号范围。ALL：集团内全部成员账号（含后续新纳管账号）；SPECIFIED：指定 TargetAppIds + 后续新纳管账号</p>
     * @param integer $SyncMode <p>同步模式。1：仅同步未配置的账号；2：全部覆盖（默认 2）</p>
     * @param boolean $SyncStorageLanguage <p>是否连带同步存储语言配置，默认 false</p>
     * @param array $TargetAppIds <p>显式指定的存量目标成员 AppId 列表（可选）</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("SourceAppId",$param) and $param["SourceAppId"] !== null) {
            $this->SourceAppId = $param["SourceAppId"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("SyncStorageLanguage",$param) and $param["SyncStorageLanguage"] !== null) {
            $this->SyncStorageLanguage = $param["SyncStorageLanguage"];
        }

        if (array_key_exists("TargetAppIds",$param) and $param["TargetAppIds"] !== null) {
            $this->TargetAppIds = $param["TargetAppIds"];
        }
    }
}
