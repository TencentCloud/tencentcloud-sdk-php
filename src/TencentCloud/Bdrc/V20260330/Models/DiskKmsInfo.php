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
 * 云盘 KMS 相关信息
 *
 * @method string getSourceDiskId() 获取<p>生产端云盘ID</p>
 * @method void setSourceDiskId(string $SourceDiskId) 设置<p>生产端云盘ID</p>
 * @method string getTargetKmsKeyId() 获取<p>目标端云盘使用的 KMS ID，只有生产端为加密盘时需要传，不传使用默认 KMS。</p>
 * @method void setTargetKmsKeyId(string $TargetKmsKeyId) 设置<p>目标端云盘使用的 KMS ID，只有生产端为加密盘时需要传，不传使用默认 KMS。</p>
 */
class DiskKmsInfo extends AbstractModel
{
    /**
     * @var string <p>生产端云盘ID</p>
     */
    public $SourceDiskId;

    /**
     * @var string <p>目标端云盘使用的 KMS ID，只有生产端为加密盘时需要传，不传使用默认 KMS。</p>
     */
    public $TargetKmsKeyId;

    /**
     * @param string $SourceDiskId <p>生产端云盘ID</p>
     * @param string $TargetKmsKeyId <p>目标端云盘使用的 KMS ID，只有生产端为加密盘时需要传，不传使用默认 KMS。</p>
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
        if (array_key_exists("SourceDiskId",$param) and $param["SourceDiskId"] !== null) {
            $this->SourceDiskId = $param["SourceDiskId"];
        }

        if (array_key_exists("TargetKmsKeyId",$param) and $param["TargetKmsKeyId"] !== null) {
            $this->TargetKmsKeyId = $param["TargetKmsKeyId"];
        }
    }
}
