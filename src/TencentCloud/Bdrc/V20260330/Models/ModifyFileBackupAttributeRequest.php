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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyFileBackupAttribute请求参数结构体
 *
 * @method string getBackupId() 获取备份ID
 * @method void setBackupId(string $BackupId) 设置备份ID
 * @method string getBackupName() 获取<p>备份的名称，最长128个字符</p>
 * @method void setBackupName(string $BackupName) 设置<p>备份的名称，最长128个字符</p>
 * @method boolean getIsPermanent() 获取是否为永久保留的备份。
 * @method void setIsPermanent(boolean $IsPermanent) 设置是否为永久保留的备份。
 * @method string getDeadline() 获取备份到期时间，ISO 8601 格式字符串，如 2026-01-01T00:00:00+08:00。
 * @method void setDeadline(string $Deadline) 设置备份到期时间，ISO 8601 格式字符串，如 2026-01-01T00:00:00+08:00。
 */
class ModifyFileBackupAttributeRequest extends AbstractModel
{
    /**
     * @var string 备份ID
     */
    public $BackupId;

    /**
     * @var string <p>备份的名称，最长128个字符</p>
     */
    public $BackupName;

    /**
     * @var boolean 是否为永久保留的备份。
     */
    public $IsPermanent;

    /**
     * @var string 备份到期时间，ISO 8601 格式字符串，如 2026-01-01T00:00:00+08:00。
     */
    public $Deadline;

    /**
     * @param string $BackupId 备份ID
     * @param string $BackupName <p>备份的名称，最长128个字符</p>
     * @param boolean $IsPermanent 是否为永久保留的备份。
     * @param string $Deadline 备份到期时间，ISO 8601 格式字符串，如 2026-01-01T00:00:00+08:00。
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
        if (array_key_exists("BackupId",$param) and $param["BackupId"] !== null) {
            $this->BackupId = $param["BackupId"];
        }

        if (array_key_exists("BackupName",$param) and $param["BackupName"] !== null) {
            $this->BackupName = $param["BackupName"];
        }

        if (array_key_exists("IsPermanent",$param) and $param["IsPermanent"] !== null) {
            $this->IsPermanent = $param["IsPermanent"];
        }

        if (array_key_exists("Deadline",$param) and $param["Deadline"] !== null) {
            $this->Deadline = $param["Deadline"];
        }
    }
}
