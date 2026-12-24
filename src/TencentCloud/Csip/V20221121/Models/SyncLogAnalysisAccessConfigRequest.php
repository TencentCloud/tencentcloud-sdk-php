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
 * SyncLogAnalysisAccessConfig请求参数结构体
 *
 * @method integer getSyncMode() 获取<p>同步模式</p>
 * @method void setSyncMode(integer $SyncMode) 设置<p>同步模式</p>
 * @method array getTargetAppIds() 获取<p>目标appID</p>
 * @method void setTargetAppIds(array $TargetAppIds) 设置<p>目标appID</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class SyncLogAnalysisAccessConfigRequest extends AbstractModel
{
    /**
     * @var integer <p>同步模式</p>
     */
    public $SyncMode;

    /**
     * @var array <p>目标appID</p>
     */
    public $TargetAppIds;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param integer $SyncMode <p>同步模式</p>
     * @param array $TargetAppIds <p>目标appID</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("TargetAppIds",$param) and $param["TargetAppIds"] !== null) {
            $this->TargetAppIds = $param["TargetAppIds"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
